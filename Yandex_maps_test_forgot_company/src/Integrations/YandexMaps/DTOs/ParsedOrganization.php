<?php

namespace Src\Integrations\YandexMaps\DTOs;

final readonly class ParsedOrganization
{
    /**
     * @param  list<ParsedReview>  $reviews
     */
    public function __construct(
        public string $sourceUrl,
        public ?string $yandexOrgId,
        public string $name,
        public string $rating,
        public int $ratingsCount,
        public int $reviewsCount,
        public array $reviews,
    ) {}
}
