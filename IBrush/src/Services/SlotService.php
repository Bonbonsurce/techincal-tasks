<?php

namespace Src\Services;

use App\Models\Slot;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Src\Repositories\SlotRepository;

readonly class SlotService
{
    private const DAYS_AHEAD = 7;

    private const WORKDAY_START_HOUR = 9;

    private const WORKDAY_END_HOUR = 18;

    public function __construct(
        private SlotRepository $repository,
    ) {}

    public function getSlotsByUser(User $user): Collection
    {
        return $this->repository->getByUserId($user->id);
    }

    public function getEmptySlots(): Collection
    {
        $booked = $this->repository->getBookedDatetimes()->flip();
        $slots = collect();
        $now = CarbonImmutable::now();

        for ($day = 0; $day < self::DAYS_AHEAD; $day++) {
            $date = $now->startOfDay()->addDays($day);

            for ($hour = self::WORKDAY_START_HOUR; $hour < self::WORKDAY_END_HOUR; $hour++) {
                foreach ([0, 30] as $minute) {
                    $datetime = $date->setTime($hour, $minute);

                    if ($datetime->lessThanOrEqualTo($now)) {
                        continue;
                    }

                    $formatted = $datetime->format('Y-m-d H:i:s');

                    if ($booked->has($formatted)) {
                        continue;
                    }

                    $slots->push((object) [
                        'id' => $datetime->getTimestamp(),
                        'datetime' => $formatted,
                    ]);
                }
            }
        }

        return $slots;
    }

    public function book(User $user, int $id): bool
    {
        $datetime = CarbonImmutable::createFromTimestamp($id);

        if (! $this->isValidSlotTime($datetime)) {
            return false;
        }

        if ($this->repository->existsByDatetime($datetime)) {
            return false;
        }

        $this->repository->create([
            'user_id' => $user->id,
            'datetime' => $datetime->format('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function reject(User $user, int $id): bool
    {
        $slot = $this->findById($id);

        if ($slot === null || $slot->user_id !== $user->id) {
            return false;
        }

        return $this->repository->delete($slot);
    }

    public function findById(int $id): ?Slot
    {
        return $this->repository->findById($id);
    }

    private function isValidSlotTime(CarbonImmutable $datetime): bool
    {
        if (! in_array($datetime->minute, [0, 30], true) || $datetime->second !== 0) {
            return false;
        }

        if ($datetime->hour < self::WORKDAY_START_HOUR || $datetime->hour >= self::WORKDAY_END_HOUR) {
            return false;
        }

        if ($datetime->lessThanOrEqualTo(CarbonImmutable::now())) {
            return false;
        }

        $lastDay = CarbonImmutable::now()->startOfDay()->addDays(self::DAYS_AHEAD - 1)->endOfDay();

        return $datetime->lessThanOrEqualTo($lastDay);
    }
}
