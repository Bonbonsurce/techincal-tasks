<?php

namespace Src\Integrations\YandexMaps\Contracts;

use Src\Integrations\YandexMaps\DTOs\YandexHttpResponse;

interface YandexMapsHttpClientInterface
{
    public function get(string $url): YandexHttpResponse;
}
