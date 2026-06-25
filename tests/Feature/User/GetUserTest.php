<?php

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_user_by_id(): void
    {
        // TODO: seed a user and assert the response shape
        $this->markTestIncomplete('Requires user factory setup.');
    }

    public function test_it_returns_404_for_unknown_user(): void
    {
        $response = $this->getJson('/api/users/non-existent-id');

        $response->assertNotFound();
    }
}
