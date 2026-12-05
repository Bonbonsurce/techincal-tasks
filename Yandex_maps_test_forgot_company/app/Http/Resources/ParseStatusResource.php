<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\DTOs\Organization\ParseStatusData;

/**
 * @mixin ParseStatusData
 */
class ParseStatusResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ParseStatusData $status */
        $status = $this->resource;

        return [
            'status' => $status->status->value,
            'progress' => $status->progress,
            'failure_reason' => $status->failureReason?->value,
            'error_message' => $status->errorMessage,
            'last_parsed_at' => $status->lastParsedAt,
        ];
    }
}
