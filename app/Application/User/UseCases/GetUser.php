<?php

namespace App\Application\User\UseCases;

use App\Application\User\DTOs\UserResponseDTO;
use App\Domain\User\Repositories\UserRepositoryInterface;

class GetUser
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(string $id): UserResponseDTO
    {
        // TODO: implement
    }
}
