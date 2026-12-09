<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Лимит попыток входа в админку (спека 041, US5).
 */
class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_wrong_password_returns_to_login_with_message_and_email(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Неверный e-mail или пароль.'])
            ->assertSessionHasInput('email', $user->email);
    }

    public function test_sixth_attempt_is_blocked_even_with_right_password(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Слишком много попыток входа', session('errors')->first('email'));
        $this->assertGuest();

        RateLimiter::clear(mb_strtolower($user->email).'|127.0.0.1');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin'));
        $this->assertAuthenticatedAs($user);
    }
}
