<?php

namespace Src\Application\DTOs\Review;

final readonly class ReviewsPageData
{
    /**
     * @param  list<ReviewData>  $reviews
     */
    public function __construct(
        public array $reviews,
        public int $currentPage,
        public int $lastPage,
        public int $perPage,
        public int $total,
    ) {}
}
