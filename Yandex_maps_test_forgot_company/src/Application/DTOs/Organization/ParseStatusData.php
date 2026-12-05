<?php

namespace Src\Application\DTOs\Organization;

use App\Models\Organization;
use Src\Application\Enums\ParseFailureReason;
use Src\Application\Enums\ParseStatus;

final readonly class ParseStatusData
{
    public function __construct(
        public ParseStatus $status,
        public int $progress,
        public ?ParseFailureReason $failureReason,
        public ?string $errorMessage,
        public ?string $lastParsedAt,
    ) {}

    public static function fromModel(Organization $organization): self
    {
        return new self(
            status: $organization->parse_status,
            progress: $organization->parse_progress,
            failureReason: $organization->parse_failure_reason,
            errorMessage: $organization->parse_error_message,
            lastParsedAt: $organization->last_parsed_at?->toIso8601String(),
        );
    }
}
