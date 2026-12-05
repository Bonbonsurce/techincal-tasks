<?php

namespace Src\Application\DTOs\Organization;

final readonly class OrganizationResultData
{
    public function __construct(public ?OrganizationData $organization) {}
}
