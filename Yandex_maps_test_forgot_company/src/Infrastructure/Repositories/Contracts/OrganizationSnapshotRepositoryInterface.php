<?php

namespace Src\Infrastructure\Repositories\Contracts;

use App\Models\Organization;
use App\Models\OrganizationSnapshot;

interface OrganizationSnapshotRepositoryInterface
{
    public function createFromOrganization(Organization $organization): OrganizationSnapshot;

    public function latest(int $organizationId): ?OrganizationSnapshot;
}
