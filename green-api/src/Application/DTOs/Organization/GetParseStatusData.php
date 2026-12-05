<?php

namespace Src\Application\DTOs\Organization;

final readonly class GetParseStatusData
{
    public function __construct(public int $userId) {}
}
