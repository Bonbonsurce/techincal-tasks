<?php

namespace Src\Repositories;

use App\Models\User;

readonly class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }
}
