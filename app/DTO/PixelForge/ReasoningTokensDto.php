<?php

namespace App\DTO\PixelForge;

use App\Enum\Generation\Quality;
use Spatie\LaravelData\Data;

class ReasoningTokensDto extends Data
{
    public function __construct(
        public readonly TokenRangeDto $low,
        public readonly TokenRangeDto $medium,
        public readonly TokenRangeDto $high,
    ) {}

    public function forQuality(Quality $quality): TokenRangeDto
    {
        return match ($quality) {
            Quality::LOW => $this->low,
            Quality::MEDIUM => $this->medium,
            Quality::HIGH => $this->high,
        };
    }
}
