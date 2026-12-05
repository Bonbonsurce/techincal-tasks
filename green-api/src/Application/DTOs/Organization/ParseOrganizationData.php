<?php

namespace Src\Application\DTOs\Organization;

final readonly class ParseOrganizationData
{
    public function __construct(public int $organizationId) {}
}
