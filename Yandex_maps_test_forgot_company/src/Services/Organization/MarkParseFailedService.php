<?php

namespace Src\Services\Organization;

use Src\Application\DTOs\Organization\MarkParseFailedData;
use Src\Application\Enums\ParseStatus;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;

class MarkParseFailedService
{
    public function __construct(private readonly OrganizationRepositoryInterface $organizations) {}

    public function handle(MarkParseFailedData $data): void
    {
        $organization = $this->organizations->findById($data->organizationId);

        if ($organization === null) {
            return;
        }

        $this->organizations->markStatus(
            $organization,
            ParseStatus::Failed,
            $organization->parse_progress,
            $data->reason,
            $data->message,
        );
    }
}
