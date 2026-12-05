<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\PlanTier;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegisterUser
{
    /**
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function handle(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $tier = PlanTier::Trial;

            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'plan_tier' => $tier,
                'video_credits' => $tier->videoCredits(),
                'text_credits' => $tier->textCredits(),
            ]);
        });
    }
}