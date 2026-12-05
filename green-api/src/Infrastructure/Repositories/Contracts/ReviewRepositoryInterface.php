<?php

namespace Src\Infrastructure\Repositories\Contracts;

use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Application\DTOs\Review\ReviewPersistData;

interface ReviewRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateByOrganizationId(int $organizationId, int $page, int $perPage): LengthAwarePaginator;

    /**
     * @param  list<ReviewPersistData>  $reviews
     */
    public function upsertMany(int $organizationId, array $reviews): void;

    public function deleteByOrganizationId(int $organizationId): void;
}
