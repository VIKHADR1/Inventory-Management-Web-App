<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register()
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/v1/auth/register', $data, ['Accept' => '*/*']);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'user',
                'access_token',
                'token_type',
            ]);

        $this->assertDatabaseHas('users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->withToken($response->json('access_token'))
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('email', $data['email']);
    }

    public function test_user_can_login()
    {
        $this->seed();

        $data = [
            'email' => 'test@example.com',
            'password' => 'password123',
        ];

        $response = $this->postJson('/api/v1/auth/login', $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user',
                'access_token',
                'token_type',
            ]);

        $dashboard = $this->withToken($response->json('access_token'))
            ->getJson('/api/v1/dashboard/stats')
            ->assertOk();

        $this->assertGreaterThan(0, $dashboard->json('total_products'));
        $this->assertGreaterThan(0, $dashboard->json('total_orders'));
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $data = [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ];

        $response = $this->postJson('/api/v1/auth/login', $data);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Invalid credentials.']);
    }

    public function test_authenticated_user_can_get_profile()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->getJson('/api/v1/auth/me');

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $user->id]);
    }

    public function test_authenticated_user_can_logout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/v1/auth/logout');

        $response->assertStatus(204);

        // Verify token is deleted
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
        ]);
    }

    public function test_register_validation()
    {
        $response = $this->postJson('/api/v1/auth/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_registration_returns_json_for_duplicate_email_with_browser_accept_header(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Another User',
            'email' => $user->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], ['Accept' => '*/*'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_guest_api_requests_return_json_without_an_accept_header(): void
    {
        $this->get('/api/v1/dashboard/stats')
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_login_validation()
    {
        $response = $this->postJson('/api/v1/auth/login', [], ['Accept' => '*/*']);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }
}
