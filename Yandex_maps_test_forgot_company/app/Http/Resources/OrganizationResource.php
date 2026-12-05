<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\DTOs\Organization\OrganizationData;

/**
 * @mixin OrganizationData
 */
class OrganizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OrganizationData $organization */
        $organization = $this->resource;

        return [
            'id' => $organization->id,
            'source_url' => $organization->sourceUrl,
            'yandex_org_id' => $organization->yandexOrgId,
            'name' => $organization->name,
            'rating' => $organization->rating,
            'ratings_count' => $organization->ratingsCount,
            'reviews_count' => $organization->reviewsCount,
            'parse_status' => $organization->parseStatus->value,
            'parse_failure_reason' => $organization->parseFailureReason?->value,
            'parse_error_message' => $organization->parseErrorMessage,
            'parse_progress' => $organization->parseProgress,
            'last_parsed_at' => $organization->lastParsedAt,
        ];
    }
}
