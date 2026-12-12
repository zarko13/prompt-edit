<?php

namespace App\Enum\Generation;

enum Size: string
{
    case SQUARE = "1024x1024";
    case LANDSCAPE = "1536x1024";
    case PORTRAIT = "1024x1536";


    public function label(): string
    {
        return match ($this) {
            self::SQUARE => "Square",
            self::LANDSCAPE => "Landscape",
            self::PORTRAIT => "Portrait"
        };
    }

    public static function options(): array
    {
        return array_map(fn(self $size) => [
            'value' => $size->value,
            'label' => $size->label(),
        ], self::cases());
    }
}
