<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_user_can_log_in_and_land_on_the_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-panjang-1']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia-panjang-1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected_without_leaking_which_field_failed(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-panjang-1']);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah-total',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_repeated_failures_are_throttled(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-panjang-1']);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'salah-total',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah-total',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many', (string) session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }
}
