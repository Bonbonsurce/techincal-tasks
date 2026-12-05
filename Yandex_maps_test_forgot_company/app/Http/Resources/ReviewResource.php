<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\DTOs\Review\ReviewData;

/**
 * @mixin ReviewData
 */
class ReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ReviewData $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'external_id' => $review->externalId,
            'author' => $review->authorName,
            'published_at' => $review->publishedAt,
            'text' => $review->text,
            'rating' => $review->rating,
        ];
    }
}
