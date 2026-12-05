<?php

namespace Src\Application\Exceptions;

class ParseAlreadyInProgressException extends ApplicationException
{
    public function __construct(string $message = 'Парсинг этой организации уже выполняется.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 409;
    }
}
