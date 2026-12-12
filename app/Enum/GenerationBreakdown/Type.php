<?php

namespace App\Enum\GenerationBreakdown;

enum Type: int
{
    case ESTIMATE = 1;
    case ACTUAL = 2;

    public function label(): string
    {
        return match ($this) {
            self::ESTIMATE => "Estimate",
            self::ACTUAL => "Actual"
        };
    }
}
