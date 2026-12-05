<?php

namespace Src\Integrations\YandexMaps\Extractors;

use Carbon\CarbonImmutable;
use Src\Integrations\YandexMaps\DTOs\ExtractedOrganizationPage;
use Src\Integrations\YandexMaps\DTOs\ParsedReview;

class YandexMapsPageExtractor
{
    public function extract(string $html): ?ExtractedOrganizationPage
    {
        $node = $this->findRatingNode($html);

        if ($node !== null) {
            return new ExtractedOrganizationPage(
                name: $this->stringValue($node['name'] ?? $node['title'] ?? null) ?? 'Организация',
                rating: $this->formatRating($node['ratingData']['ratingValue'] ?? null),
                ratingsCount: (int) ($node['ratingData']['ratingCount'] ?? 0),
                reviewsCount: (int) ($node['ratingData']['reviewCount'] ?? 0),
                reviews: $this->mapReviews($node['reviewResults']['reviews'] ?? $node['reviews'] ?? []),
                hasStructuredReviews: true,
            );
        }

        return $this->fromOpenGraph($html);
    }

    public function looksLikeCaptcha(string $html): bool
    {
        $hasReviews = str_contains($html, '"reviewId"') || str_contains($html, '"ratingData"');
        $hasChallenge = preg_match('/showcaptcha|checkcaptcha|smartcaptcha|captcha\.yandex/i', $html) === 1;

        return $hasChallenge && ! $hasReviews;
    }

    /**
     * @param  array<mixed>  $node
     * @return array<mixed>|null
     */
    private function searchRatingNode(array $node): ?array
    {
        if (
            isset($node['ratingData'])
            && is_array($node['ratingData'])
            && (isset($node['ratingData']['ratingCount']) || isset($node['ratingData']['reviewCount']))
        ) {
            return $node;
        }

        foreach ($node as $value) {
            if (is_array($value)) {
                $found = $this->searchRatingNode($value);

                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findRatingNode(string $html): ?array
    {
        if (preg_match_all('#<script[^>]*type="application/json"[^>]*>(.*?)</script>#si', $html, $matches) < 1) {
            return null;
        }

        $blocks = $matches[1];
        usort($blocks, fn (string $left, string $right): int => strlen($right) <=> strlen($left));

        foreach ($blocks as $block) {
            $decoded = json_decode(html_entity_decode($block, ENT_QUOTES), true);

            if (! is_array($decoded)) {
                $decoded = json_decode($block, true);
            }

            if (! is_array($decoded)) {
                continue;
            }

            $found = $this->searchRatingNode($decoded);

            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    private function fromOpenGraph(string $html): ?ExtractedOrganizationPage
    {
        if (preg_match('#og:description"\s+content="([^"]+)"#', $html, $descriptionMatch) !== 1) {
            return null;
        }

        $description = html_entity_decode($descriptionMatch[1], ENT_QUOTES);

        if (preg_match('#Рейтинг\s+([\d,.]+)\s+на основе\s+([\d\s]+)\s+оцен\w+\s+и\s+([\d\s]+)\s+отзыв#u', $description, $matches) !== 1) {
            return null;
        }

        $name = 'Организация';

        if (preg_match('#og:title"\s+content="([^"]+)"#', $html, $titleMatch) === 1) {
            $name = trim(explode(',', html_entity_decode($titleMatch[1], ENT_QUOTES))[0]);
        }

        return new ExtractedOrganizationPage(
            name: $name,
            rating: $this->formatRating(str_replace(',', '.', $matches[1])),
            ratingsCount: (int) str_replace(' ', '', $matches[2]),
            reviewsCount: (int) str_replace(' ', '', $matches[3]),
            reviews: [],
            hasStructuredReviews: false,
        );
    }

    /**
     * @return list<ParsedReview>
     */
    private function mapReviews(mixed $rawReviews): array
    {
        if (! is_array($rawReviews)) {
            return [];
        }

        $reviews = [];

        foreach ($rawReviews as $raw) {
            if (! is_array($raw)) {
                continue;
            }

            $review = $this->mapReview($raw);

            if ($review !== null) {
                $reviews[] = $review;
            }
        }

        return $reviews;
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    private function mapReview(array $raw): ?ParsedReview
    {
        $externalId = $this->stringValue($raw['reviewId'] ?? $raw['id'] ?? null);

        if ($externalId === null) {
            return null;
        }

        $author = $raw['author'] ?? null;
        $authorName = 'Аноним';

        if (is_array($author)) {
            $authorName = $this->stringValue($author['name'] ?? $author['public_id'] ?? null) ?? $authorName;
        } elseif (is_string($author) && $author !== '') {
            $authorName = $author;
        } else {
            $authorName = $this->stringValue($raw['authorName'] ?? null) ?? $authorName;
        }

        $publishedAt = $this->stringValue($raw['updatedTime'] ?? $raw['timeCreated'] ?? $raw['date'] ?? null);

        return new ParsedReview(
            externalId: $externalId,
            authorName: $authorName,
            publishedAt: $publishedAt === null
                ? CarbonImmutable::now()
                : CarbonImmutable::parse($publishedAt),
            text: $this->stringValue($raw['text'] ?? $raw['message'] ?? '') ?? '',
            rating: max(0, min(5, (int) ($raw['rating'] ?? $raw['stars'] ?? 0))),
        );
    }

    private function formatRating(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '0.00';
        }

        return number_format((float) str_replace(',', '.', (string) $value), 2, '.', '');
    }

    private function stringValue(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $string = trim((string) $value);

        return $string === '' ? null : $string;
    }
}
