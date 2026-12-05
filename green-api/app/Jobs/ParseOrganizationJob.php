<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Src\Application\DTOs\Organization\MarkParseFailedData;
use Src\Application\DTOs\Organization\ParseOrganizationData;
use Src\Application\Enums\ParseFailureReason;
use Src\Integrations\YandexMaps\Exceptions\YandexMapsException;
use Src\Services\Organization\MarkParseFailedService;
use Src\Services\Organization\ParseOrganizationService;
use Throwable;

class ParseOrganizationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 60, 120];

    public function __construct(public int $organizationId) {}

    public function handle(ParseOrganizationService $service): void
    {
        $service->handle(new ParseOrganizationData($this->organizationId));
    }

    public function failed(?Throwable $exception): void
    {
        $reason = $exception instanceof YandexMapsException
            ? $exception->failureReason()
            : ParseFailureReason::Unknown;

        app(MarkParseFailedService::class)->handle(new MarkParseFailedData(
            organizationId: $this->organizationId,
            message: $exception?->getMessage() ?? 'Неизвестная ошибка парсинга.',
            reason: $reason,
        ));
    }
}
