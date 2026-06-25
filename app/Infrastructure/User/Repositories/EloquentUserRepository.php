<?php

namespace App\Infrastructure\User\Repositories;

use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\UserId;
use App\Infrastructure\User\Models\UserModel;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(UserId $id): ?User
    {
        // TODO: implement
    }

    public function findByEmail(Email $email): ?User
    {
        // TODO: implement
    }

    public function save(User $user): void
    {
        // TODO: implement
    }

    public function delete(UserId $id): void
    {
        // TODO: implement
    }

    public function findAll(): array
    {
        // TODO: implement
    }
}
