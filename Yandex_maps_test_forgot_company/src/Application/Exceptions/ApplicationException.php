<?php

namespace Src\Application\Exceptions;

use RuntimeException;

abstract class ApplicationException extends RuntimeException
{
    abstract public function status(): int;

    public function errorCode(): string
    {
        return class_basename(static::class);
    }
}
