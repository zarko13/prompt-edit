<?php

namespace App\DTO\Generation;

use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;

class TokenBreakdownDto extends Data
{
    #[Computed]
    public readonly string $totalTokens;

    public function __construct(
        public readonly string $promptTokens,
        public readonly string $imagesTokens,
        public readonly string $outputTokens,
        public readonly string $reasoningTokens
    ) {
        $this->totalTokens = bcadd(bcadd(bcadd($this->promptTokens, $this->imagesTokens), $this->outputTokens), $this->reasoningTokens);
    }
}
