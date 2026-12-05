<?php

namespace Src\Application\Enums;

enum ParseStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';

    public function isInProgress(): bool
    {
        return $this === self::Pending || $this === self::Processing;
    }
}
