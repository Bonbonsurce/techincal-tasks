<?php

namespace Src\Infrastructure\Repositories\Eloquent;

use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Application\DTOs\Review\ReviewPersistData;
use Src\Infrastructure\Repositories\Contracts\ReviewRepositoryInterface;

class ReviewRepository implements ReviewRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateByOrganizationId(int $organizationId, int $page, int $perPage): LengthAwarePaginator
    {
        return Review::query()
            ->where('organization_id', $organizationId)
            ->orderByDesc('published_at')
            ->paginate(perPage: $perPage, page: $page);
    }

    /**
     * @param  list<ReviewPersistData>  $reviews
     */
    public function upsertMany(int $organizationId, array $reviews): void
    {
        foreach ($reviews as $review) {
            Review::query()->updateOrCreate(
                [
                    'organization_id' => $organizationId,
                    'external_id' => $review->externalId,
                ],
                [
                    'author_name' => $review->authorName,
                    'published_at' => $review->publishedAt,
                    'text' => $review->text,
                    'rating' => $review->rating,
                ],
            );
        }
    }

    public function deleteByOrganizationId(int $organizationId): void
    {
        Review::query()->where('organization_id', $organizationId)->delete();
    }
}
