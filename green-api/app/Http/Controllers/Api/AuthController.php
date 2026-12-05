<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\DTOs\Auth\GetAuthenticatedUserData;
use Src\Application\DTOs\Auth\LoginData;
use Src\Application\DTOs\Auth\LogoutData;
use Src\Services\Auth\GetAuthenticatedUserService;
use Src\Services\Auth\LoginService;
use Src\Services\Auth\LogoutService;

class AuthController extends Controller
{
    public function login(LoginRequest $request, LoginService $service): JsonResponse
    {
        $user = $service->handle(new LoginData(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
            remember: $request->boolean('remember'),
        ));

        $request->session()->regenerate();

        return (new UserResource($user))->response();
    }

    public function logout(Request $request, LogoutService $service): JsonResponse
    {
        $service->handle(new LogoutData((int) $request->user()?->id));

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(status: 204);
    }

    public function me(Request $request, GetAuthenticatedUserService $service): UserResource
    {
        $user = $service->handle(new GetAuthenticatedUserData((int) $request->user()?->id));

        return new UserResource($user);
    }
}
