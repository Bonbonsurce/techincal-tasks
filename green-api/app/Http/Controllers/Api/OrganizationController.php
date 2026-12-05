<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrganizationLinkRequest;
use App\Http\Resources\OrganizationResource;
use App\Http\Resources\ParseStatusResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\DTOs\Organization\GetOrganizationData;
use Src\Application\DTOs\Organization\GetParseStatusData;
use Src\Application\DTOs\Organization\RefreshOrganizationData;
use Src\Application\DTOs\Organization\SaveOrganizationLinkData;
use Src\Services\Organization\GetOrganizationService;
use Src\Services\Organization\GetParseStatusService;
use Src\Services\Organization\RefreshOrganizationService;
use Src\Services\Organization\SaveOrganizationLinkService;

class OrganizationController extends Controller
{
    public function show(Request $request, GetOrganizationService $service): JsonResponse
    {
        $result = $service->handle(new GetOrganizationData((int) $request->user()?->id));

        return response()->json([
            'data' => $result->organization === null
                ? null
                : (new OrganizationResource($result->organization))->resolve(),
        ]);
    }

    public function update(
        StoreOrganizationLinkRequest $request,
        SaveOrganizationLinkService $service,
    ): OrganizationResource {
        $organization = $service->handle(new SaveOrganizationLinkData(
            userId: (int) $request->user()?->id,
            url: $request->string('url')->toString(),
        ));

        return new OrganizationResource($organization);
    }

    public function parseStatus(Request $request, GetParseStatusService $service): ParseStatusResource
    {
        $status = $service->handle(new GetParseStatusData((int) $request->user()?->id));

        return new ParseStatusResource($status);
    }

    public function refresh(Request $request, RefreshOrganizationService $service): OrganizationResource
    {
        $organization = $service->handle(new RefreshOrganizationData((int) $request->user()?->id));

        return new OrganizationResource($organization);
    }
}
