<?php

namespace Src\Services\Organization;

use App\Models\Review;
use Src\Application\DTOs\Review\ListReviewsData;
use Src\Application\DTOs\Review\ReviewData;
use Src\Application\DTOs\Review\ReviewsPageData;
use Src\Application\Exceptions\OrganizationNotFoundException;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\ReviewRepositoryInterface;

class GetOrganizationReviewsService
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizations,
        private readonly ReviewRepositoryInterface $reviews,
    ) {}

    public function handle(ListReviewsData $data): ReviewsPageData
    {
        $organization = $this->organizations->findByUserId($data->userId);

        if ($organization === null) {
            throw new OrganizationNotFoundException;
        }

        $perPage = (int) config('yandex.reviews_per_page');
        $page = $this->reviews->paginateByOrganizationId($organization->id, $data->page, $perPage);

        return new ReviewsPageData(
            reviews: array_values($page->getCollection()->map(
                fn (Review $review): ReviewData => ReviewData::fromModel($review),
            )->all()),
            currentPage: $page->currentPage(),
            lastPage: $page->lastPage(),
            perPage: $page->perPage(),
            total: $page->total(),
        );
    }
}
