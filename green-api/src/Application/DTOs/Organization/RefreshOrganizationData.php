<?php

namespace Src\Application\DTOs\Organization;

final readonly class RefreshOrganizationData
{
    public function __construct(public int $userId) {}
}
