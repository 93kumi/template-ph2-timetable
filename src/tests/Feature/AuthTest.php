<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function test_authentication_forms_are_available_to_guests(): void
    {
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_registration_creates_a_hashed_user_and_logs_them_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/entries');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->assertTrue(Hash::check(
            'password123',
            User::where('email', 'test@example.com')->value('password')
        ));
    }

    public function test_registration_validates_required_unique_and_confirmed_fields(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->from('/register')->post('/register', [
            'name' => '',
            'email' => 'invalid',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors([
                'name' => 'The name field is required.',
                'email' => 'The email field must be a valid email address.',
                'password' => 'The password field must be at least 8 characters.',
            ]);

        $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors([
            'password' => 'The password field confirmation does not match.',
        ]);

        $this->from('/register')->post('/register', [])->assertSessionHasErrors([
            'name' => 'The name field is required.',
            'email' => 'The email field is required.',
            'password' => 'The password field is required.',
        ]);

        $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors([
            'email' => 'The email has already been taken.',
        ]);
    }

    public function test_login_authenticates_valid_credentials_and_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'These credentials do not match our records.',
            ]);

        $previousSessionId = $this->app['session']->getId();
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/entries');

        $this->assertNotSame($previousSessionId, $this->app['session']->getId());
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_and_protected_urls_require_authentication(): void
    {
        $this->get('/entries')->assertRedirect('/login');
        $this->post('/entries')->assertRedirect('/login');
        $this->get('/courses')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/entries')->assertRedirect('/login');
    }
}
