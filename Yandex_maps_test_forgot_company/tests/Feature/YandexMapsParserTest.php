<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsBannedException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsEmptyResponseException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsMarkupChangedException;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsUnavailableException;
use Src\Integrations\YandexMaps\YandexMapsParser;
use Tests\TestCase;

class YandexMapsParserTest extends TestCase
{
    public function test_parses_all_pages_and_deduplicates_reviews(): void
    {
        Http::fake([
            'https://yandex.com/maps/org/cafe/1124715036/reviews/' => Http::response(
                file_get_contents(base_path('tests/Fixtures/yandex/reviews_page.html')),
            ),
            'https://yandex.com/maps/org/cafe/1124715036/reviews/?page=2' => Http::response(
                file_get_contents(base_path('tests/Fixtures/yandex/second_page.html')),
            ),
            'https://yandex.com/maps/org/cafe/1124715036/reviews/?page=3' => Http::response(
                file_get_contents(base_path('tests/Fixtures/yandex/empty_page.html')),
            ),
        ]);

        $parsed = app(YandexMapsParser::class)->parse(
            new YandexOrganizationUrl('https://yandex.ru/maps/org/cafe/1124715036'),
        );

        $this->assertSame('Тестовое Кафе', $parsed->name);
        $this->assertSame('1124715036', $parsed->yandexOrgId);
        $this->assertSame('4.70', $parsed->rating);
        $this->assertSame(1234, $parsed->ratingsCount);
        $this->assertSame(567, $parsed->reviewsCount);
        $this->assertCount(4, $parsed->reviews);
        $this->assertSame(['rev-1', 'rev-2', 'rev-3', 'rev-4'], array_map(
            fn ($review) => $review->externalId,
            $parsed->reviews,
        ));
    }

    public function test_throws_on_captcha(): void
    {
        Http::fake(['*' => Http::response(file_get_contents(base_path('tests/Fixtures/yandex/captcha.html')))]);

        $this->expectException(YandexMapsBannedException::class);

        app(YandexMapsParser::class)->parse(
            new YandexOrganizationUrl('https://yandex.ru/maps/org/cafe/1'),
        );
    }

    public function test_throws_on_unavailable_page(): void
    {
        Http::fake(['*' => Http::response('error', 503)]);

        $this->expectException(YandexMapsUnavailableException::class);

        app(YandexMapsParser::class)->parse(
            new YandexOrganizationUrl('https://yandex.ru/maps/org/cafe/1'),
        );
    }

    public function test_throws_on_empty_html(): void
    {
        Http::fake(['*' => Http::response('tiny')]);

        $this->expectException(YandexMapsEmptyResponseException::class);

        app(YandexMapsParser::class)->parse(
            new YandexOrganizationUrl('https://yandex.ru/maps/org/cafe/1'),
        );
    }

    public function test_throws_when_markup_changed(): void
    {
        Http::fake(['*' => Http::response(file_get_contents(base_path('tests/Fixtures/yandex/broken.html')))]);

        $this->expectException(YandexMapsMarkupChangedException::class);

        app(YandexMapsParser::class)->parse(
            new YandexOrganizationUrl('https://yandex.ru/maps/org/cafe/1'),
        );
    }
}
