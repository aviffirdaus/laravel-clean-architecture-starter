<?php

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_an_existing_user(): void
    {
        // TODO: seed a user and assert 204 response
        $this->markTestIncomplete('Requires user factory setup.');
    }

    public function test_it_returns_404_for_unknown_user(): void
    {
        $response = $this->deleteJson('/api/users/non-existent-id');

        $response->assertNotFound();
    }
}
