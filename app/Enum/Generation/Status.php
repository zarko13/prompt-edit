<?php

namespace App\Enum\Generation;

enum Status: int
{
    case PENDING = 1;
    case PROCESSING = 2;
    case FAILED = 3;
    case COMPLETED = 4;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => "Pending",
            self::PROCESSING => "Processing",
            self::FAILED => "Failed",
            self::COMPLETED => "Completed"
        };
    }

    public static function options(): array
    {
        return array_map(fn(self $status) => [
            'value' => $status->value,
            'label' => $status->label(),
        ], self::cases());
    }
}
