<?php

namespace Tests\Unit\Domain\User;

use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\UserId;
use PHPUnit\Framework\TestCase;

class UserEntityTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = new User(
            id: new UserId('01J5ZYX1234ABCDEFG'),
            email: new Email('john@example.com'),
            name: 'John Doe',
            createdAt: new \DateTimeImmutable('2024-01-01'),
        );
    }

    public function test_it_returns_correct_id(): void
    {
        $this->assertSame('01J5ZYX1234ABCDEFG', $this->user->getId()->getValue());
    }

    public function test_it_returns_correct_email(): void
    {
        $this->assertSame('john@example.com', $this->user->getEmail()->getValue());
    }

    public function test_it_returns_correct_name(): void
    {
        $this->assertSame('John Doe', $this->user->getName());
    }
}
