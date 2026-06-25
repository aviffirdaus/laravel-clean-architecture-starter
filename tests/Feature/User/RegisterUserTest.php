<?php

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'secret123',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => ['id', 'name', 'email', 'created_at']]);
    }

    public function test_registration_fails_with_missing_fields(): void
    {
        $response = $this->postJson('/api/users', []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_registration_fails_with_duplicate_email(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'secret123',
        ];

        $this->postJson('/api/users', $payload);
        $response = $this->postJson('/api/users', $payload);

        $response->assertConflict();
    }
}
