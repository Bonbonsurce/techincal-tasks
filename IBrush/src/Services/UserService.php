<?php

namespace Src\Services;

use App\Models\User;
use Src\Repositories\UserRepository;

readonly class UserService
{
    public function __construct(
        private UserRepository $repository,
    ) {}

    public function getUser(): User
    {
        return $this->repository->findByEmail('test@test.test');
    }
}
