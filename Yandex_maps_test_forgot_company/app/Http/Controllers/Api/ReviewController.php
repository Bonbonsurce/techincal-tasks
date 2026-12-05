<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ListReviewsRequest;
use App\Http\Resources\ReviewsPageResource;
use Src\Application\DTOs\Review\ListReviewsData;
use Src\Services\Organization\GetOrganizationReviewsService;

class ReviewController extends Controller
{
    public function index(ListReviewsRequest $request, GetOrganizationReviewsService $service): ReviewsPageResource
    {
        $page = $service->handle(new ListReviewsData(
            userId: (int) $request->user()?->id,
            page: max(1, $request->integer('page', 1)),
        ));

        return new ReviewsPageResource($page);
    }
}
