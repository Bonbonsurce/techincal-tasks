<?php

namespace Src\Application\Exceptions;

class AuthenticationFailedException extends ApplicationException
{
    public function __construct(string $message = 'Неверный email или пароль.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 401;
    }
}
