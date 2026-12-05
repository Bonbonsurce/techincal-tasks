<?php

namespace Tests\Unit;

use Src\Application\Exceptions\InvalidYandexUrlException;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Tests\TestCase;

class YandexOrganizationUrlTest extends TestCase
{
    public function test_parses_org_url_with_slug(): void
    {
        $url = new YandexOrganizationUrl('https://yandex.ru/maps/org/shokoladnitsa/1124715036');

        $this->assertSame('1124715036', $url->organizationId);
        $this->assertSame('shokoladnitsa', $url->slug);
        $this->assertSame(
            'https://yandex.com/maps/org/shokoladnitsa/1124715036/reviews/',
            $url->reviewsUrl('https://yandex.com'),
        );
        $this->assertSame(
            'https://yandex.com/maps/org/shokoladnitsa/1124715036/reviews/?page=2',
            $url->reviewsUrl('https://yandex.com', 2),
        );
    }

    public function test_parses_org_url_without_slug(): void
    {
        $url = new YandexOrganizationUrl('https://yandex.com/maps/org/1124715036/reviews');

        $this->assertSame('1124715036', $url->organizationId);
        $this->assertNull($url->slug);
    }

    public function test_adds_https_if_missing(): void
    {
        $url = new YandexOrganizationUrl('yandex.ru/maps/org/cafe/99');

        $this->assertSame('https://yandex.ru/maps/org/cafe/99', $url->value);
        $this->assertSame('99', $url->organizationId);
    }

    public function test_rejects_non_yandex_url(): void
    {
        $this->expectException(InvalidYandexUrlException::class);

        new YandexOrganizationUrl('https://example.com/maps/org/1');
    }

    public function test_short_link_is_valid_but_has_no_id(): void
    {
        $url = new YandexOrganizationUrl('https://yandex.ru/maps/-/CHqabc');

        $this->assertNull($url->organizationId);
    }
}
