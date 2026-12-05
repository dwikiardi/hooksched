<?php

declare(strict_types=1);

namespace Tests\Feature\Credits;

use App\Actions\DeductCredits;
use App\Exceptions\InsufficientCreditsException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeductCreditsTest extends TestCase
{
    use RefreshDatabase;

    private DeductCredits $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new DeductCredits();
    }

    public function test_video_credits_are_deducted(): void
    {
        $user = User::factory()->create(['video_credits' => 3, 'text_credits' => 20]);

        $this->action->video($user);

        $this->assertSame(2, $user->fresh()->video_credits);
        $this->assertSame(20, $user->fresh()->text_credits);
    }

    public function test_text_credits_are_deducted(): void
    {
        $user = User::factory()->create(['video_credits' => 3, 'text_credits' => 20]);

        $this->action->text($user, 5);

        $this->assertSame(15, $user->fresh()->text_credits);
        $this->assertSame(3, $user->fresh()->video_credits);
    }

    public function test_deduction_refuses_to_go_negative(): void
    {
        $user = User::factory()->create(['video_credits' => 1]);

        $this->action->video($user);

        try {
            $this->action->video($user);
            $this->fail('Expected InsufficientCreditsException.');
        } catch (InsufficientCreditsException $e) {
            $this->assertSame('video', $e->creditType);
        }

        $this->assertSame(0, $user->fresh()->video_credits);
    }

    public function test_balance_is_unchanged_when_there_is_not_enough_left(): void
    {
        $user = User::factory()->create(['text_credits' => 2]);

        $this->expectException(InsufficientCreditsException::class);

        try {
            $this->action->text($user, 3);
        } finally {
            $this->assertSame(2, $user->fresh()->text_credits);
        }
    }

    public function test_amount_must_be_positive(): void
    {
        $user = User::factory()->create();

        $this->expectException(\InvalidArgumentException::class);

        $this->action->video($user, 0);
    }

    public function test_caller_instance_is_refreshed_after_deduction(): void
    {
        $user = User::factory()->create(['video_credits' => 2]);

        $this->action->video($user);

        $this->assertSame(1, $user->video_credits);
    }
}
