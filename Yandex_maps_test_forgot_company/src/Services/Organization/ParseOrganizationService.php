<?php

namespace Src\Services\Organization;

use Src\Application\DTOs\Organization\ParseOrganizationData;
use Src\Application\DTOs\Review\ReviewPersistData;
use Src\Application\Enums\ParseStatus;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\OrganizationSnapshotRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\ReviewRepositoryInterface;
use Src\Integrations\YandexMaps\Contracts\YandexMapsParserInterface;
use Src\Integrations\YandexMaps\DTOs\ParsedReview;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsException;

class ParseOrganizationService
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizations,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly OrganizationSnapshotRepositoryInterface $snapshots,
        private readonly YandexMapsParserInterface $parser,
    ) {}

    public function handle(ParseOrganizationData $data): void
    {
        $organization = $this->organizations->findById($data->organizationId);

        if ($organization === null) {
            return;
        }

        $this->organizations->markStatus($organization, ParseStatus::Processing, 10);

        try {
            $parsed = $this->parser->parse(new YandexOrganizationUrl($organization->source_url));

            if (
                $organization->yandex_org_id !== null
                && $parsed->yandexOrgId !== null
                && $organization->yandex_org_id !== $parsed->yandexOrgId
            ) {
                $this->reviews->deleteByOrganizationId($organization->id);
            }

            $this->reviews->upsertMany(
                $organization->id,
                array_map(
                    fn (ParsedReview $review): ReviewPersistData => ReviewPersistData::fromParsed($review),
                    $parsed->reviews,
                ),
            );

            $updated = $this->organizations->applyParsedResult($organization, $parsed);
            $this->snapshots->createFromOrganization($updated);
        } catch (YandexMapsException $exception) {
            if (! $exception->isRetryable()) {
                $this->organizations->markStatus(
                    $organization->refresh(),
                    ParseStatus::Failed,
                    $organization->parse_progress,
                    $exception->failureReason(),
                    $exception->getMessage(),
                );

                return;
            }

            throw $exception;
        }
    }
}
