<?php

namespace Src\Services\Organization;

use Src\Application\DTOs\Organization\GetOrganizationData;
use Src\Application\DTOs\Organization\OrganizationData;
use Src\Application\DTOs\Organization\OrganizationResultData;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;

class GetOrganizationService
{
    public function __construct(private readonly OrganizationRepositoryInterface $organizations) {}

    public function handle(GetOrganizationData $data): OrganizationResultData
    {
        $organization = $this->organizations->findByUserId($data->userId);

        return new OrganizationResultData(
            organization: $organization === null ? null : OrganizationData::fromModel($organization),
        );
    }
}
