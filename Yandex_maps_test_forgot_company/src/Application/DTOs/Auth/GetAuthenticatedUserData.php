<?php

namespace Src\Application\DTOs\Auth;

final readonly class GetAuthenticatedUserData
{
    public function __construct(public int $userId) {}
}
