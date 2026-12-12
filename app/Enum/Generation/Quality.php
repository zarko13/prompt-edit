<?php

namespace App\Enum\Generation;

enum Quality: string
{
    case LOW = "low";
    case MEDIUM = "medium";
    case HIGH = "high";


    public function label(): string
    {
        return match ($this) {
            self::LOW => "Low",
            self::MEDIUM => "Medium",
            self::HIGH => "High"
        };
    }

    public static function options(): array
    {
        return array_map(fn(self $quality) => [
            'value' => $quality->value,
            'label' => $quality->label(),
        ], self::cases());
    }
}
