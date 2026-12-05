<?php

namespace Src\Application\ValueObjects;

use InvalidArgumentException;

final readonly class Rating
{
    public function __construct(public int $value)
    {
        if ($value < 0 || $value > 5) {
            throw new InvalidArgumentException('Оценка должна быть в диапазоне от 0 до 5.');
        }
    }
}
