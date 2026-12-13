<?php

namespace App\Enum\Transaction;

enum Type: int
{
    case CREDIT = 1;
    case RESERVATION = 2;
    case REFUND = 3;
    case CAPTURE = 4;
    case PROVIDER_PAYMENT = 5;

    public function label(): string
    {
        return match ($this) {
            self::CREDIT => "Credit",
            self::RESERVATION => "Reservation",
            self::REFUND => "Refund",
            self::CAPTURE => "Capture",
            self::PROVIDER_PAYMENT => "Provider Payment",
        };
    }
}
