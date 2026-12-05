<?php

namespace Tests\Unit;

use Src\Integrations\YandexMaps\Extractors\YandexMapsPageExtractor;
use Tests\TestCase;

class YandexMapsPageExtractorTest extends TestCase
{
    public function test_extracts_rating_counts_and_reviews_from_state_json(): void
    {
        $html = (string) file_get_contents(base_path('tests/Fixtures/yandex/reviews_page.html'));
        $page = (new YandexMapsPageExtractor)->extract($html);

        $this->assertNotNull($page);
        $this->assertTrue($page->hasStructuredReviews);
        $this->assertSame('Тестовое Кафе', $page->name);
        $this->assertSame('4.70', $page->rating);
        $this->assertSame(1234, $page->ratingsCount);
        $this->assertSame(567, $page->reviewsCount);
        $this->assertCount(3, $page->reviews);
        $this->assertSame('rev-1', $page->reviews[0]->externalId);
        $this->assertSame('Иван П.', $page->reviews[0]->authorName);
        $this->assertSame(5, $page->reviews[0]->rating);
        $this->assertSame('Отлично', $page->reviews[0]->text);
        $this->assertSame('2026-05-01', $page->reviews[0]->publishedAt->format('Y-m-d'));
        $this->assertSame('Мария К.', $page->reviews[1]->authorName);
        $this->assertSame('Алексей', $page->reviews[2]->authorName);
        $this->assertSame(3, $page->reviews[2]->rating);
    }

    public function test_falls_back_to_open_graph_counters(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
<meta property="og:title" content="Кафе Пушкинъ, Москва">
<meta property="og:description" content="Рейтинг 4,9 на основе 15055 оценки и 5913 отзывов">
</head>
<body>fallback page without application/json ratingData block, padded for length.</body>
</html>
HTML;

        $page = (new YandexMapsPageExtractor)->extract($html);

        $this->assertNotNull($page);
        $this->assertFalse($page->hasStructuredReviews);
        $this->assertSame('Кафе Пушкинъ', $page->name);
        $this->assertSame('4.90', $page->rating);
        $this->assertSame(15055, $page->ratingsCount);
        $this->assertSame(5913, $page->reviewsCount);
        $this->assertSame([], $page->reviews);
    }

    public function test_returns_null_when_markup_is_unknown(): void
    {
        $html = (string) file_get_contents(base_path('tests/Fixtures/yandex/broken.html'));

        $this->assertNull((new YandexMapsPageExtractor)->extract($html));
    }

    public function test_detects_captcha_without_review_payload(): void
    {
        $html = (string) file_get_contents(base_path('tests/Fixtures/yandex/captcha.html'));

        $this->assertTrue((new YandexMapsPageExtractor)->looksLikeCaptcha($html));
    }

    public function test_does_not_treat_review_page_as_captcha(): void
    {
        $html = (string) file_get_contents(base_path('tests/Fixtures/yandex/reviews_page.html'));

        $this->assertFalse((new YandexMapsPageExtractor)->looksLikeCaptcha($html));
    }
}
