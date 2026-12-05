<?php

namespace Src\Infrastructure\Repositories\Eloquent;

use App\Models\Organization;
use Src\Application\Enums\ParseFailureReason;
use Src\Application\Enums\ParseStatus;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;
use Src\Integrations\YandexMaps\DTOs\ParsedOrganization;

class OrganizationRepository implements OrganizationRepositoryInterface
{
    public function findById(int $id): ?Organization
    {
        return Organization::query()->find($id);
    }

    public function findByUserId(int $userId): ?Organization
    {
        return Organization::query()->where('user_id', $userId)->first();
    }

    public function saveLink(int $userId, string $sourceUrl, ?string $yandexOrgId): Organization
    {
        $organization = $this->findByUserId($userId) ?? new Organization([
            'user_id' => $userId,
        ]);

        $urlChanged = $organization->exists && $organization->source_url !== $sourceUrl;

        $organization->source_url = $sourceUrl;
        $organization->yandex_org_id = $yandexOrgId;
        $organization->parse_status = ParseStatus::Pending;
        $organization->parse_failure_reason = null;
        $organization->parse_error_message = null;
        $organization->parse_progress = 0;

        if ($urlChanged) {
            $organization->name = null;
            $organization->rating = null;
            $organization->ratings_count = 0;
            $organization->reviews_count = 0;
            $organization->last_parsed_at = null;
        }

        $organization->save();

        return $organization->refresh();
    }

    public function markStatus(
        Organization $organization,
        ParseStatus $status,
        int $progress,
        ?ParseFailureReason $failureReason = null,
        ?string $errorMessage = null,
    ): Organization {
        $organization->parse_status = $status;
        $organization->parse_progress = $progress;
        $organization->parse_failure_reason = $failureReason;
        $organization->parse_error_message = $errorMessage;
        $organization->save();

        return $organization->refresh();
    }

    public function applyParsedResult(Organization $organization, ParsedOrganization $parsed): Organization
    {
        $organization->source_url = $parsed->sourceUrl;
        $organization->yandex_org_id = $parsed->yandexOrgId ?? $organization->yandex_org_id;
        $organization->name = $parsed->name;
        $organization->rating = $parsed->rating;
        $organization->ratings_count = $parsed->ratingsCount;
        $organization->reviews_count = $parsed->reviewsCount;
        $organization->parse_status = ParseStatus::Completed;
        $organization->parse_failure_reason = null;
        $organization->parse_error_message = null;
        $organization->parse_progress = 100;
        $organization->last_parsed_at = now();
        $organization->save();

        return $organization->refresh();
    }
}
