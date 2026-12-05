<?php

namespace Src\Application\DTOs\Review;

final readonly class ListReviewsData
{
    public function __construct(
        public int $userId,
        public int $page,
    ) {}
}
