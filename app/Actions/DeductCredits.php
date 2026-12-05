<?php

declare(strict_types=1);

namespace App\Actions;

use App\Exceptions\InsufficientCreditsException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DeductCredits
{
    public function video(User $user, int $amount = 1): void
    {
        $this->deduct($user, 'video_credits', 'video', $amount);
    }

    public function text(User $user, int $amount = 1): void
    {
        $this->deduct($user, 'text_credits', 'text', $amount);
    }

    private function deduct(User $user, string $column, string $label, int $amount): void
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Credit amount must be at least 1.');
        }

        DB::transaction(function () use ($user, $column, $label, $amount) {
            $locked = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $available = (int) $locked->getAttribute($column);

            if ($available < $amount) {
                throw new InsufficientCreditsException($label, $amount, $available);
            }

            $locked->setAttribute($column, $available - $amount)->save();

            $user->setAttribute($column, $available - $amount);
            $user->syncOriginalAttribute($column);
        });
    }
}