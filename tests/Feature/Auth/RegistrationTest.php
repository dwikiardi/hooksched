<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_new_user_is_created_on_the_trial_plan(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@hooksched.test',
            'password' => 'rahasia-panjang-1',
            'password_confirmation' => 'rahasia-panjang-1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@hooksched.test')->sole();

        $this->assertSame('trial', $user->plan_tier->value);
        $this->assertSame(3, $user->video_credits);
        $this->assertSame(20, $user->text_credits);
        $this->assertTrue(password_verify('rahasia-panjang-1', $user->password));
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'dipakai@hooksched.test']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'dipakai@hooksched.test',
            'password' => 'rahasia-panjang-1',
            'password_confirmation' => 'rahasia-panjang-1',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_password_must_be_confirmed(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@hooksched.test',
            'password' => 'rahasia-panjang-1',
            'password_confirmation' => 'beda-sama-sekali',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_short_password_is_rejected(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@hooksched.test',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertSame(0, User::count());
    }
}
