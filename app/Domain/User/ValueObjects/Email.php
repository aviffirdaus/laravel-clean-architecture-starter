<?php

namespace App\Domain\User\ValueObjects;

final readonly class Email
{
    private readonly string $value;

    public function __construct(string $value)
    {
        $normalized = strtolower(trim($value));
        if (! filter_var($normalized, FILTER_VALIDATE_EMAIL)){
            throw new \InvalidArgumentException(
                sprintf('"%s" is not a valid email address.', $value)
            );
        }
        $this->value = $normalized;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
