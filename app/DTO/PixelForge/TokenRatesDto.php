<?php

namespace App\DTO\PixelForge;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class TokenRatesDto extends Data
{
    public function __construct(
        public readonly string $inputTextTokens,
        public readonly string $inputImageTokens,
        public readonly string $outputTokens,
        public readonly string $reasoningTokens,
    ) {}
}
