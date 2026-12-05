<?php

namespace Src\Application\DTOs\Organization;

final readonly class GetOrganizationData
{
    public function __construct(public int $userId) {}
}
