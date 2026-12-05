<?php

namespace Src\Application\DTOs\Organization;

final readonly class SaveOrganizationLinkData
{
    public function __construct(
        public int $userId,
        public string $url,
    ) {}
}
