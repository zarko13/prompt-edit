<?php

namespace App\DTO\PixelForge;

use App\Enum\Generation\Quality;
use Spatie\LaravelData\Data;

class OutputTokensDto extends Data
{
    public function __construct(
        public readonly SizeTokensDto $low,
        public readonly SizeTokensDto $medium,
        public readonly SizeTokensDto $high,
    ) {}

    public function forQuality(Quality $quality): SizeTokensDto
    {
        return match ($quality) {
            Quality::LOW => $this->low,
            Quality::MEDIUM => $this->medium,
            Quality::HIGH => $this->high,
        };
    }
}
