<?php

namespace Tests\Unit\Domain\User;

use App\Domain\User\ValueObjects\Email;
use PHPUnit\Framework\TestCase;

class EmailValueObjectTest extends TestCase
{
    public function test_it_stores_email_value(): void
    {
        $email = new Email('test@example.com');

        $this->assertSame('test@example.com', $email->getValue());
    }

    public function test_it_casts_to_string(): void
    {
        $email = new Email('test@example.com');

        $this->assertSame('test@example.com', (string) $email);
    }

    public function test_it_equals_another_email_with_same_value(): void
    {
        $a = new Email('test@example.com');
        $b = new Email('test@example.com');

        $this->assertTrue($a->equals($b));
    }

    public function test_it_does_not_equal_a_different_email(): void
    {
        $a = new Email('a@example.com');
        $b = new Email('b@example.com');

        $this->assertFalse($a->equals($b));
    }
}
