<?php

namespace Src\Application\DTOs\Review;

use DateTimeInterface;
use Src\Integrations\YandexMaps\DTOs\ParsedReview;

final readonly class ReviewPersistData
{
    public function __construct(
        public string $externalId,
        public string $authorName,
        public DateTimeInterface $publishedAt,
        public string $text,
        public int $rating,
    ) {}

    public static function fromParsed(ParsedReview $review): self
    {
        return new self(
            externalId: $review->externalId,
            authorName: $review->authorName,
            publishedAt: $review->publishedAt,
            text: $review->text,
            rating: $review->rating,
        );
    }
}
