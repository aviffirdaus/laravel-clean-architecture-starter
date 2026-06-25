<?php

namespace App\Presentation\Http\Controllers\Api;

use App\Application\User\DTOs\RegisterUserDTO;
use App\Application\User\DTOs\UpdateUserDTO;
use App\Application\User\UseCases\DeleteUser;
use App\Application\User\UseCases\GetUser;
use App\Application\User\UseCases\RegisterUser;
use App\Application\User\UseCases\UpdateUser;
use App\Presentation\Http\Requests\RegisterUserRequest;
use App\Presentation\Http\Requests\UpdateUserRequest;
use App\Presentation\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function __construct(
        private readonly RegisterUser $registerUser,
        private readonly GetUser $getUser,
        private readonly UpdateUser $updateUser,
        private readonly DeleteUser $deleteUser,
    ) {}

    public function store(RegisterUserRequest $request): JsonResponse
    {
        // TODO: implement
    }

    public function show(string $id): JsonResponse
    {
        // TODO: implement
    }

    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        // TODO: implement
    }

    public function destroy(string $id): JsonResponse
    {
        // TODO: implement
    }
}
