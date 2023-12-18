<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Str;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_user_gets_redirected_if_new_password_is_required(): void
    {
        $user = User::factory()->create([
            'password_changed_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('change-password'));
    }

    public function test_user_have_to_change_password_after_first_login(): void
    {
        $user = User::factory()->create([
            'password_changed_at' => null,
        ]);

        $this->actingAs($user)
            ->from(route('admin-center.index'))
            ->put(route('password.update'), [
                'current_password' => 'password',
                'password' => $password = Str::password(12),
                'password_confirmation' => $password,
            ])
            ->assertRedirect(route('dashboard'));
    }
}
