<?php

namespace App\Application\User\UseCases;

use App\Application\User\DTOs\RegisterUserDTO;
use App\Application\User\DTOs\UserResponseDTO;
use App\Domain\User\Repositories\UserRepositoryInterface;

class RegisterUser
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(RegisterUserDTO $dto): UserResponseDTO
    {
        // TODO: implement
    }
}
