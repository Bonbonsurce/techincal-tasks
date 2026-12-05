<?php

namespace Src\Infrastructure\Repositories\Eloquent;

use App\Models\Organization;
use App\Models\OrganizationSnapshot;
use Src\Infrastructure\Repositories\Contracts\OrganizationSnapshotRepositoryInterface;

class OrganizationSnapshotRepository implements OrganizationSnapshotRepositoryInterface
{
    public function createFromOrganization(Organization $organization): OrganizationSnapshot
    {
        $snapshot = new OrganizationSnapshot([
            'organization_id' => $organization->id,
            'rating' => $organization->rating,
            'ratings_count' => $organization->ratings_count,
            'reviews_count' => $organization->reviews_count,
            'payload' => [
                'source_url' => $organization->source_url,
                'yandex_org_id' => $organization->yandex_org_id,
                'name' => $organization->name,
                'rating' => $organization->rating,
                'ratings_count' => $organization->ratings_count,
                'reviews_count' => $organization->reviews_count,
            ],
            'created_at' => now(),
        ]);

        $snapshot->save();

        return $snapshot;
    }

    public function latest(int $organizationId): ?OrganizationSnapshot
    {
        return OrganizationSnapshot::query()
            ->where('organization_id', $organizationId)
            ->orderByDesc('id')
            ->first();
    }
}
