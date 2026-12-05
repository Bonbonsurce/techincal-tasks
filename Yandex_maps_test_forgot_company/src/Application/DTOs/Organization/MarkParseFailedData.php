<?php

namespace Src\Application\DTOs\Organization;

use Src\Application\Enums\ParseFailureReason;

final readonly class MarkParseFailedData
{
    public function __construct(
        public int $organizationId,
        public string $message,
        public ParseFailureReason $reason = ParseFailureReason::Unknown,
    ) {}
}
