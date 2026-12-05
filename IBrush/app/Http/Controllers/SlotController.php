<?php

namespace App\Http\Controllers;

use App\Http\Resources\SlotResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Services\SlotService;
use Src\Services\UserService;

class SlotController extends Controller
{
    public function __construct(
        public readonly SlotService $service,
        public readonly UserService $userService,
    ) {}

    public function indexFree(Request $request): AnonymousResourceCollection
    {
        return SlotResource::collection($this->service->getEmptySlots());
    }

    public function indexMe(Request $request): AnonymousResourceCollection
    {
        $user = $this->userService->getUser();

        return SlotResource::collection($this->service->getSlotsByUser($user));
    }

    public function book(Request $request, int $id): JsonResponse
    {
        $user = $this->userService->getUser();
        $success = $this->service->book($user, $id);

        return response()->json(
            [
                'success' => $success,
                'message' => $success ? "Successfuly booked" : "Not sucess",
            ],
            $success ? 200 : 400,
        );
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $user = $this->userService->getUser();
        $success = $this->service->reject($user, $id);

        return response()->json(
            [
                'message' => $success ? "Successfuly rejected" : "asdasda",
                'success' => $success,
            ],
            $success ? 200 : 400,
        );
    }
}
