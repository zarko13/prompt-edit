<?php

namespace App\Enum\Balance;

enum Type: int
{
    case AVAILABLE = 1;
    case RESERVATION = 2;
    case PLATFORM = 3;

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::RESERVATION => 'Reservation',
            self::PLATFORM => 'Platfrom',
        };
    }
}
