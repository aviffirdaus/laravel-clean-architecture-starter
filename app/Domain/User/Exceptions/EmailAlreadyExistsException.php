<?php

namespace App\Domain\User\Exceptions;

use DomainException;

class EmailAlreadyExistsException extends DomainException
{
    public static function withEmail(string $email): self
    {
        return new self("Email [{$email}] is already registered.");
    }
}
