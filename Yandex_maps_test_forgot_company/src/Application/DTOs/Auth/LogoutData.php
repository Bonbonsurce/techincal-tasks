<?php

namespace Src\Application\DTOs\Auth;

final readonly class LogoutData
{
    public function __construct(public int $userId) {}
}
