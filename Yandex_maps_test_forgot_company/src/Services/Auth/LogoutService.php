<?php

namespace Src\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Src\Application\DTOs\Auth\LogoutData;

class LogoutService
{
    public function handle(LogoutData $data): void
    {
        if ((int) Auth::id() !== $data->userId) {
            return;
        }

        Auth::logout();
    }
}
