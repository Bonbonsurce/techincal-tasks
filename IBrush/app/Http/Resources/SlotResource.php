<?php

namespace App\Http\Resources;

use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SlotResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $datetime = $this->datetime;

        return [
            'id' => $this->id,
            'datetime' => $datetime instanceof CarbonInterface
                ? $datetime->format('Y-m-d H:i:s')
                : $datetime,
        ];
    }
}
