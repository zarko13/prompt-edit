<?php

namespace App\Enum\Transaction;

enum Type: int
{
    case CREDIT = 1;

    public function label(): string
    {
        return match ($this) {
            self::CREDIT => 'Credit'
        };
    }
}
