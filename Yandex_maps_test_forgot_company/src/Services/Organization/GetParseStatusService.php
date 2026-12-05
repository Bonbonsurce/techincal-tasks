<?php

namespace Src\Services\Organization;

use Src\Application\DTOs\Organization\GetParseStatusData;
use Src\Application\DTOs\Organization\ParseStatusData;
use Src\Application\Exceptions\OrganizationNotFoundException;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;

class GetParseStatusService
{
    public function __construct(private readonly OrganizationRepositoryInterface $organizations) {}

    public function handle(GetParseStatusData $data): ParseStatusData
    {
        $organization = $this->organizations->findByUserId($data->userId);

        if ($organization === null) {
            throw new OrganizationNotFoundException;
        }

        return ParseStatusData::fromModel($organization);
    }
}
