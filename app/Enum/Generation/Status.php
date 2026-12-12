<?php

namespace App\Enum\Generation;

enum Status: int
{
    case QUEUED = 1;
    case PROCESSING = 2;
    case FAILED = 3;
    case SUCCEEDED = 4;

    public function label(): string
    {
        return match ($this) {
            self::QUEUED => "Queued",
            self::PROCESSING => "Processing",
            self::FAILED => "Failed",
            self::SUCCEEDED => "Succeeded"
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
