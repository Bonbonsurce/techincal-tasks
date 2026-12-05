<?php

namespace Src\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Src\Application\DTOs\Auth\AuthenticatedUserData;
use Src\Application\DTOs\Auth\LoginData;
use Src\Application\Exceptions\AuthenticationFailedException;
use Src\Infrastructure\Repositories\Contracts\UserRepositoryInterface;

class LoginService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function handle(LoginData $data): AuthenticatedUserData
    {
        $user = $this->users->findByEmail($data->email);

        if ($user === null || ! Hash::check($data->password, $user->password)) {
            throw new AuthenticationFailedException;
        }

        Auth::login($user, $data->remember);

        return AuthenticatedUserData::fromUser($user);
    }
}
