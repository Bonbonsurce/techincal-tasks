<?php

namespace Src\Integrations\YandexMaps\DTOs;

final readonly class YandexHttpResponse
{
    public function __construct(
        public int $status,
        public string $body,
        public string $effectiveUrl,
    ) {}

    public function isSuccessful(): bool
    {
        return $this->status >= 200 && $this->status < 300;
    }
}
