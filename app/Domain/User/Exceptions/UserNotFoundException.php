<?php

namespace App\Domain\User\Exceptions;

use DomainException;

class UserNotFoundException extends DomainException
{
    public static function withId(string $id): self
    {
        return new self("User with ID [{$id}] not found.");
    }
}
