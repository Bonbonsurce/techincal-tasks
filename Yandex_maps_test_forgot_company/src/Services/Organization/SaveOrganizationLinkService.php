<?php

namespace Src\Services\Organization;

use App\Jobs\ParseOrganizationJob;
use Src\Application\DTOs\Organization\OrganizationData;
use Src\Application\DTOs\Organization\SaveOrganizationLinkData;
use Src\Application\Exceptions\ParseAlreadyInProgressException;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\ReviewRepositoryInterface;

class SaveOrganizationLinkService
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizations,
        private readonly ReviewRepositoryInterface $reviews,
    ) {}

    public function handle(SaveOrganizationLinkData $data): OrganizationData
    {
        $url = new YandexOrganizationUrl($data->url);
        $existing = $this->organizations->findByUserId($data->userId);

        if ($existing !== null && $existing->parse_status->isInProgress()) {
            throw new ParseAlreadyInProgressException;
        }

        $organization = $this->organizations->saveLink(
            $data->userId,
            $url->value,
            $url->organizationId,
        );

        if ($existing !== null && $existing->source_url !== $url->value) {
            $this->reviews->deleteByOrganizationId($organization->id);
        }

        ParseOrganizationJob::dispatch($organization->id);

        return OrganizationData::fromModel($organization);
    }
}
