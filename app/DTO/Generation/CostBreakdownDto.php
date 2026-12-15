<?php

namespace App\DTO\Generation;

use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Data;

class CostBreakdownDto extends Data
{
    #[Hidden, Computed]
    public readonly string $providerCost;

    public function __construct(
        #[Hidden]
        public readonly string $promptCost,
        #[Hidden]
        public readonly string $imagesCost,
        #[Hidden]
        public readonly string $outputCost,
        #[Hidden]
        public readonly string $reasoningCost
    ) {
        $this->providerCost = bcadd(bcadd($this->promptCost, $this->imagesCost), bcadd($this->outputCost, $this->reasoningCost));
    }
}
