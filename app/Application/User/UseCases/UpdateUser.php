<?php

namespace App\Application\User\UseCases;

use App\Application\User\DTOs\UpdateUserDTO;
use App\Application\User\DTOs\UserResponseDTO;
use App\Domain\User\Repositories\UserRepositoryInterface;

class UpdateUser
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(UpdateUserDTO $dto): UserResponseDTO
    {
        // TODO: implement
    }
}
