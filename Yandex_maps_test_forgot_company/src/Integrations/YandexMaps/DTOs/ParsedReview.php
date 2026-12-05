<?php

namespace Src\Integrations\YandexMaps\DTOs;

use DateTimeInterface;

final readonly class ParsedReview
{
    public function __construct(
        public string $externalId,
        public string $authorName,
        public DateTimeInterface $publishedAt,
        public string $text,
        public int $rating,
    ) {}
}
