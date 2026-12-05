<?php

namespace Src\Services\Organization;

use App\Jobs\ParseOrganizationJob;
use Src\Application\DTOs\Organization\OrganizationData;
use Src\Application\DTOs\Organization\RefreshOrganizationData;
use Src\Application\Enums\ParseStatus;
use Src\Application\Exceptions\OrganizationNotFoundException;
use Src\Application\Exceptions\ParseAlreadyInProgressException;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;

class RefreshOrganizationService
{
    public function __construct(private readonly OrganizationRepositoryInterface $organizations) {}

    public function handle(RefreshOrganizationData $data): OrganizationData
    {
        $organization = $this->organizations->findByUserId($data->userId);

        if ($organization === null) {
            throw new OrganizationNotFoundException;
        }

        if ($organization->parse_status->isInProgress()) {
            throw new ParseAlreadyInProgressException;
        }

        $organization = $this->organizations->markStatus(
            $organization,
            ParseStatus::Pending,
            0,
        );

        ParseOrganizationJob::dispatch($organization->id);

        return OrganizationData::fromModel($organization);
    }
}
