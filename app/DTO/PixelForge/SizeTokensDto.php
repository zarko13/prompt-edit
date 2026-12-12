<?php

namespace App\DTO\PixelForge;

use App\Enum\Generation\Size;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;

class SizeTokensDto extends Data
{
    public function __construct(
        #[MapName(Size::SQUARE->value)]
        public readonly int $square,
        #[MapName(Size::LANDSCAPE->value)]
        public readonly int $landscape,
        #[MapName(Size::PORTRAIT->value)]
        public readonly int $portrait,
    ) {}

    public function forSize(Size $size): int
    {
        return match ($size) {
            Size::SQUARE => $this->square,
            Size::LANDSCAPE => $this->landscape,
            Size::PORTRAIT => $this->portrait,
        };
    }
}
