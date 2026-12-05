<?php

namespace Src\Infrastructure\Repositories\Contracts;

use App\Models\Organization;
use Src\Application\Enums\ParseFailureReason;
use Src\Application\Enums\ParseStatus;
use Src\Integrations\YandexMaps\DTOs\ParsedOrganization;

interface OrganizationRepositoryInterface
{
    public function findById(int $id): ?Organization;

    public function findByUserId(int $userId): ?Organization;

    public function saveLink(int $userId, string $sourceUrl, ?string $yandexOrgId): Organization;

    public function markStatus(
        Organization $organization,
        ParseStatus $status,
        int $progress,
        ?ParseFailureReason $failureReason = null,
        ?string $errorMessage = null,
    ): Organization;

    public function applyParsedResult(Organization $organization, ParsedOrganization $parsed): Organization;
}
