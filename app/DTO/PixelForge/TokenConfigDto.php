<?php

namespace App\DTO\PixelForge;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class TokenConfigDto extends Data
{
    public function __construct(
        public readonly int $charactersPerTextToken,
        public readonly float $textTokenVariance,
        public readonly int $perReferenceImage,
        public readonly OutputTokensDto $output,
        public readonly ReasoningTokensDto $reasoning,
    ) {}
}
