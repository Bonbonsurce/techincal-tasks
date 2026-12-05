<?php

namespace Src\Application\DTOs\Review;

use App\Models\Review;

final readonly class ReviewData
{
    public function __construct(
        public int $id,
        public string $externalId,
        public string $authorName,
        public string $publishedAt,
        public string $text,
        public int $rating,
    ) {}

    public static function fromModel(Review $review): self
    {
        return new self(
            id: $review->id,
            externalId: $review->external_id,
            authorName: $review->author_name,
            publishedAt: $review->published_at->toIso8601String(),
            text: $review->text,
            rating: $review->rating,
        );
    }
}
