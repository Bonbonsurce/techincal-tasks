<?php

namespace Src\Integrations\YandexMaps\Http;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Src\Integrations\YandexMaps\Contracts\YandexMapsHttpClientInterface;
use Src\Integrations\YandexMaps\DTOs\YandexHttpResponse;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsUnavailableException;

class LaravelYandexMapsHttpClient implements YandexMapsHttpClientInterface
{
    public function get(string $url): YandexHttpResponse
    {
        $pending = Http::withHeaders([
            'User-Agent' => (string) config('yandex.parser.user_agent'),
            'Accept' => 'text/html,application/xhtml+xml',
            'Accept-Language' => 'ru-RU,ru;q=0.9,en;q=0.8',
        ])->timeout((int) config('yandex.parser.timeout'));

        $proxy = config('yandex.parser.proxy');

        if (is_string($proxy) && $proxy !== '') {
            $pending = $pending->withOptions(['proxy' => $proxy]);
        }

        try {
            $response = $pending->get($url);
        } catch (ConnectionException $exception) {
            throw new YandexMapsUnavailableException(
                'Не удалось открыть страницу Яндекс.Карт: '.$exception->getMessage(),
            );
        }

        $effectiveUri = $response->effectiveUri();

        return new YandexHttpResponse(
            status: $response->status(),
            body: $response->body(),
            effectiveUrl: $effectiveUri === null ? $url : (string) $effectiveUri,
        );
    }
}
