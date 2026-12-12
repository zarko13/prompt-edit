<?php

namespace App\DTO\PixelForge;

use Spatie\LaravelData\Data;

class TokenRangeDto extends Data
{
    public function __construct(
        public readonly int $min,
        public readonly int $max,
    ) {}
}
