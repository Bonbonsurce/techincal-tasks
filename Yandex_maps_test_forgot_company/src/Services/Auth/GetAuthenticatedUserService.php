<?php

namespace Src\Services\Auth;

use Src\Application\DTOs\Auth\AuthenticatedUserData;
use Src\Application\DTOs\Auth\GetAuthenticatedUserData;
use Src\Application\Exceptions\AuthenticationFailedException;
use Src\Infrastructure\Repositories\Contracts\UserRepositoryInterface;

class GetAuthenticatedUserService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function handle(GetAuthenticatedUserData $data): AuthenticatedUserData
    {
        $user = $this->users->findById($data->userId);

        if ($user === null) {
            throw new AuthenticationFailedException('Пользователь не найден.');
        }

        return AuthenticatedUserData::fromUser($user);
    }
}
