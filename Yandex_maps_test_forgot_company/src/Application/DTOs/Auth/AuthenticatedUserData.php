<?php

namespace Src\Application\DTOs\Auth;

use App\Models\User;

final readonly class AuthenticatedUserData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {}

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
        );
    }
}
