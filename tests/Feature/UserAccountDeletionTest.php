<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserAccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_delete_their_account()
    {
        // Create a user
        $user = User::factory()->create([
            'status' => UserStatus::ACTIVE->value
        ]);

        // Authenticate the user
        Sanctum::actingAs($user);

        // Create a token for the user
        $token = $user->createToken('test-token');

        // Make the delete request
        $response = $this->deleteJson('/api/user/me');

        // Assert the response
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Account deleted successfully'
                ]);

        // Assert the user status is set to DELETED
        $user->refresh();
        $this->assertEquals(UserStatus::DELETED->value, $user->status);

        // Assert all tokens are revoked
        $this->assertEquals(0, $user->tokens()->count());
    }

    public function test_unauthenticated_user_cannot_delete_account()
    {
        // Make the delete request without authentication
        $response = $this->deleteJson('/api/user/me');

        // Assert unauthorized response
        $response->assertStatus(401);
    }

    public function test_deleted_user_cannot_login()
    {
        // Create a user with DELETED status
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatus::DELETED->value
        ]);

        // Attempt to login
        $response = $this->postJson('/api/user/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        // Assert login is rejected
        $response->assertStatus(500)
                ->assertJsonFragment([
                    'message' => 'This account has been deleted.'
                ]);
    }

    public function test_inactive_user_cannot_login()
    {
        // Create a user with INACTIVE status
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatus::INACTIVE->value
        ]);

        // Attempt to login
        $response = $this->postJson('/api/user/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        // Assert login is rejected
        $response->assertStatus(500)
                ->assertJsonFragment([
                    'message' => 'This account is not active.'
                ]);
    }
}
