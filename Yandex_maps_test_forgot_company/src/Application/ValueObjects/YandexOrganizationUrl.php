<?php

namespace Src\Application\ValueObjects;

use Src\Application\Exceptions\InvalidYandexUrlException;

final readonly class YandexOrganizationUrl
{
    public string $value;

    public ?string $organizationId;

    public ?string $slug;

    public function __construct(string $url)
    {
        $normalized = $this->normalize($url);

        if (! $this->isValid($normalized)) {
            throw new InvalidYandexUrlException;
        }

        $this->value = $normalized;
        $this->organizationId = $this->extractOrganizationId($normalized);
        $this->slug = $this->extractSlug($normalized);
    }

    public function reviewsUrl(string $base, int $page = 1): string
    {
        if ($this->organizationId === null) {
            throw new InvalidYandexUrlException('В ссылке нет идентификатора организации.');
        }

        $path = $this->slug !== null
            ? "/maps/org/{$this->slug}/{$this->organizationId}/reviews/"
            : "/maps/org/{$this->organizationId}/reviews/";

        $url = rtrim($base, '/').$path;

        return $page > 1 ? $url.'?page='.$page : $url;
    }

    private function normalize(string $url): string
    {
        $trimmed = trim($url);

        if ($trimmed === '') {
            throw new InvalidYandexUrlException;
        }

        if (! str_starts_with($trimmed, 'http://') && ! str_starts_with($trimmed, 'https://')) {
            $trimmed = 'https://'.$trimmed;
        }

        return $trimmed;
    }

    private function isValid(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH) ?? '';

        if (! is_string($host) || ! is_string($path)) {
            return false;
        }

        $host = mb_strtolower($host);

        $isYandexHost = str_contains($host, 'yandex.') || str_contains($host, 'ya.ru');
        $looksLikeMaps = str_contains($path, '/maps')
            || str_contains($path, '/org/')
            || str_contains($host, 'maps.yandex');

        return $isYandexHost && $looksLikeMaps;
    }

    private function extractOrganizationId(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        $query = parse_url($url, PHP_URL_QUERY);
        $path = is_string($path) ? $path : '';
        $query = is_string($query) ? $query : '';

        if (preg_match('#/org/(?:([^/]+)/)?(\d+)#', $path, $matches) === 1) {
            return $matches[2];
        }

        parse_str($query, $params);

        $oid = $params['oid'] ?? $params['org_id'] ?? null;

        return is_string($oid) && $oid !== '' ? $oid : null;
    }

    private function extractSlug(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        $path = is_string($path) ? $path : '';

        if (preg_match('#/org/([^/]+)/(\d+)#', $path, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
