<?php

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_user_name(): void
    {
        // TODO: seed a user and assert the updated response
        $this->markTestIncomplete('Requires user factory setup.');
    }

    public function test_it_returns_404_for_unknown_user(): void
    {
        $response = $this->putJson('/api/users/non-existent-id', ['name' => 'New Name']);

        $response->assertNotFound();
    }

    public function test_it_rejects_invalid_email_format(): void
    {
        // TODO: seed a user and assert validation error
        $this->markTestIncomplete('Requires user factory setup.');
    }
}
