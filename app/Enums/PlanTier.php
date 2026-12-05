<?php

declare(strict_types=1);

namespace App\Enums;

enum PlanTier: string
{
    case Trial = 'trial';
    case Starter = 'starter';
    case Pro = 'pro';
    case Agency = 'agency';

    public function videoCredits(): int
    {
        return match ($this) {
            self::Trial => 3,
            self::Starter => 10,
            self::Pro => 40,
            self::Agency => 150,
        };
    }

    public function textCredits(): int
    {
        return match ($this) {
            self::Trial => 20,
            self::Starter => 50,
            self::Pro => 200,
            self::Agency => 1000,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Trial => 'Trial',
            self::Starter => 'Starter',
            self::Pro => 'Pro',
            self::Agency => 'Agency',
        };
    }
}