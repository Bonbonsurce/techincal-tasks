<?php

namespace Src\Integrations\YandexMaps\Exceptions;

use RuntimeException;
use Src\Application\Enums\ParseFailureReason;

abstract class YandexMapsException extends RuntimeException
{
    abstract public function status(): int;

    abstract public function failureReason(): ParseFailureReason;

    public function errorCode(): string
    {
        return class_basename(static::class);
    }

    public function isRetryable(): bool
    {
        return true;
    }
}
