<?php

namespace Src\Application\DTOs\Organization;

use App\Models\Organization;
use Src\Application\Enums\ParseFailureReason;
use Src\Application\Enums\ParseStatus;

final readonly class OrganizationData
{
    public function __construct(
        public int $id,
        public string $sourceUrl,
        public ?string $yandexOrgId,
        public ?string $name,
        public ?string $rating,
        public int $ratingsCount,
        public int $reviewsCount,
        public ParseStatus $parseStatus,
        public ?ParseFailureReason $parseFailureReason,
        public ?string $parseErrorMessage,
        public int $parseProgress,
        public ?string $lastParsedAt,
    ) {}

    public static function fromModel(Organization $organization): self
    {
        return new self(
            id: $organization->id,
            sourceUrl: $organization->source_url,
            yandexOrgId: $organization->yandex_org_id,
            name: $organization->name,
            rating: $organization->rating,
            ratingsCount: $organization->ratings_count,
            reviewsCount: $organization->reviews_count,
            parseStatus: $organization->parse_status,
            parseFailureReason: $organization->parse_failure_reason,
            parseErrorMessage: $organization->parse_error_message,
            parseProgress: $organization->parse_progress,
            lastParsedAt: $organization->last_parsed_at?->toIso8601String(),
        );
    }
}
