<?php

namespace Src\Integrations\YandexMaps\DTOs;

final readonly class ExtractedOrganizationPage
{
    /**
     * @param  list<ParsedReview>  $reviews
     */
    public function __construct(
        public string $name,
        public string $rating,
        public int $ratingsCount,
        public int $reviewsCount,
        public array $reviews,
        public bool $hasStructuredReviews,
    ) {}
}
