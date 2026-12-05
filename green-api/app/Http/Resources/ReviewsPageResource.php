<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\DTOs\Review\ReviewsPageData;

/**
 * @mixin ReviewsPageData
 */
class ReviewsPageResource extends JsonResource
{
    public static $wrap = null;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ReviewsPageData $page */
        $page = $this->resource;

        return [
            'data' => ReviewResource::collection($page->reviews),
            'meta' => [
                'current_page' => $page->currentPage,
                'last_page' => $page->lastPage,
                'per_page' => $page->perPage,
                'total' => $page->total,
            ],
        ];
    }
}
