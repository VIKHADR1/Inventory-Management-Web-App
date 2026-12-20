<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_registration_pages(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_is_signed_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Web User',
            'email' => 'web-user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'web-user@example.com')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', ['email' => 'web-user@example.com']);
        $this->get('/dashboard')->assertOk();
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'signin@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'signin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_web_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'signin@example.com',
            'password' => 'password123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'signin@example.com',
            'password' => 'incorrect',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
