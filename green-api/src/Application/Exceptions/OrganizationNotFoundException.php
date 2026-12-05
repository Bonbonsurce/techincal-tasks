<?php

namespace Src\Application\Exceptions;

class OrganizationNotFoundException extends ApplicationException
{
    public function __construct(string $message = 'Организация ещё не подключена.')
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return 404;
    }
}
