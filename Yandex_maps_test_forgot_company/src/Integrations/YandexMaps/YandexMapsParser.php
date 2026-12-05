<?php

namespace Src\Integrations\YandexMaps;

use Illuminate\Support\Facades\Log;
use Src\Application\Exceptions\InvalidYandexUrlException;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Integrations\YandexMaps\Contracts\YandexMapsHttpClientInterface;
use Src\Integrations\YandexMaps\Contracts\YandexMapsParserInterface;
use Src\Integrations\YandexMaps\DTOs\ExtractedOrganizationPage;
use Src\Integrations\YandexMaps\DTOs\ParsedOrganization;
use Src\Integrations\YandexMaps\DTOs\ParsedReview;
use Src\Integrations\YandexMaps\DTOs\YandexHttpResponse;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsBannedException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsEmptyResponseException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsMarkupChangedException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsUnavailableException;
use Src\Integrations\YandexMaps\Extractors\YandexMapsPageExtractor;

class YandexMapsParser implements YandexMapsParserInterface
{
    public function __construct(
        private readonly YandexMapsHttpClientInterface $http,
        private readonly YandexMapsPageExtractor $extractor,
    ) {}

    public function parse(YandexOrganizationUrl $url): ParsedOrganization
    {
        $url = $this->resolve($url);
        $firstPage = $this->fetchPage($url, 1);

        if ($firstPage->reviewsCount > 0 && $firstPage->reviews === [] && ! $firstPage->hasStructuredReviews) {
            Log::warning('Yandex Maps: есть счётчики отзывов, но JSON-блока со списком нет.', [
                'url' => $url->value,
            ]);

            throw new YandexMapsMarkupChangedException(
                'Яндекс отдал рейтинг, но структура списка отзывов изменилась.',
            );
        }

        if ($firstPage->reviewsCount > 0 && $firstPage->reviews === [] && $firstPage->hasStructuredReviews) {
            Log::warning('Yandex Maps: JSON найден, но отзывы пустые при ненулевом счётчике.', [
                'url' => $url->value,
            ]);

            throw new YandexMapsMarkupChangedException(
                'Карточка нашлась, но список отзывов прочитать не удалось — источник, похоже, изменился.',
            );
        }

        $reviews = $this->collectReviews($url, $firstPage);

        return new ParsedOrganization(
            sourceUrl: $url->value,
            yandexOrgId: $url->organizationId,
            name: $firstPage->name,
            rating: $firstPage->rating,
            ratingsCount: $firstPage->ratingsCount,
            reviewsCount: $firstPage->reviewsCount,
            reviews: $reviews,
        );
    }

    private function resolve(YandexOrganizationUrl $url): YandexOrganizationUrl
    {
        if ($url->organizationId !== null) {
            return $url;
        }

        $response = $this->http->get($url->value);
        $this->assertSuccessful($response);

        try {
            $resolved = new YandexOrganizationUrl($response->effectiveUrl);
        } catch (InvalidYandexUrlException) {
            throw new YandexMapsMarkupChangedException('Не удалось определить организацию по короткой ссылке.');
        }

        if ($resolved->organizationId === null) {
            throw new InvalidYandexUrlException('В ссылке нет идентификатора организации.');
        }

        return $resolved;
    }

    /**
     * @return list<ParsedReview>
     */
    private function collectReviews(YandexOrganizationUrl $url, ExtractedOrganizationPage $firstPage): array
    {
        $cap = (int) config('yandex.review_cap');
        $maxPages = (int) ceil($cap / 50) + 1;
        $byId = [];

        foreach ($firstPage->reviews as $review) {
            $byId[$review->externalId] = $review;
        }

        for ($page = 2; $page <= $maxPages && count($byId) < $cap; $page++) {
            $delayMs = (int) config('yandex.parser.page_delay_ms');

            if ($delayMs > 0) {
                usleep($delayMs * 1000);
            }

            $pageResult = $this->fetchPage($url, $page);

            if ($pageResult->reviews === []) {
                break;
            }

            foreach ($pageResult->reviews as $review) {
                $byId[$review->externalId] = $review;
            }
        }

        return array_values($byId);
    }

    private function fetchPage(YandexOrganizationUrl $url, int $page): ExtractedOrganizationPage
    {
        $response = $this->http->get($url->reviewsUrl((string) config('yandex.base_url'), $page));
        $this->assertSuccessful($response);

        $html = $response->body;

        if ($html === '' || strlen($html) < (int) config('yandex.parser.min_html_length')) {
            if ($page === 1) {
                throw new YandexMapsEmptyResponseException;
            }

            return new ExtractedOrganizationPage('Организация', '0.00', 0, 0, [], true);
        }

        if ($this->extractor->looksLikeCaptcha($html)) {
            throw new YandexMapsBannedException;
        }

        $extracted = $this->extractor->extract($html);

        if ($extracted === null) {
            Log::warning('Yandex Maps: не найден ratingData и запасной og:description.', [
                'url' => $url->value,
                'page' => $page,
            ]);

            if ($page === 1) {
                throw new YandexMapsMarkupChangedException;
            }

            return new ExtractedOrganizationPage('Организация', '0.00', 0, 0, [], true);
        }

        return $extracted;
    }

    private function assertSuccessful(YandexHttpResponse $response): void
    {
        if ($response->isSuccessful()) {
            return;
        }

        if (in_array($response->status, [403, 429], true)) {
            throw new YandexMapsBannedException;
        }

        throw new YandexMapsUnavailableException(
            "Страница организации в Яндекс.Картах недоступна (HTTP {$response->status}).",
        );
    }
}
