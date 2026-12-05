<?php

namespace Src\Repositories;

use App\Models\Slot;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

readonly class SlotRepository
{
    public function getByUserId(int $userId): Collection
    {
        return Slot::query()
            ->where('user_id', $userId)
            ->orderBy('datetime')
            ->get();
    }

    public function getBookedDatetimes(): Collection
    {
        return Slot::query()
            ->pluck('datetime')
            ->map(fn (CarbonInterface|string $datetime): string => $datetime instanceof CarbonInterface
                ? $datetime->format('Y-m-d H:i:s')
                : (string) $datetime
            );
    }

    public function findById(int $id): ?Slot
    {
        return Slot::query()->find($id);
    }

    public function existsByDatetime(CarbonInterface|string $datetime): bool
    {
        return Slot::query()->where('datetime', $datetime)->exists();
    }

    public function create(array $data): Slot
    {
        return Slot::query()->create($data);
    }

    public function delete(Slot $slot): bool
    {
        return (bool) $slot->delete();
    }
}
