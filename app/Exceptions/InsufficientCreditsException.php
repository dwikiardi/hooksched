<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class InsufficientCreditsException extends RuntimeException
{
    public function __construct(public readonly string $creditType, public readonly int $required, public readonly int $available)
    {
        parent::__construct("Not enough {$creditType} credits: needs {$required}, has {$available}.");
    }
}