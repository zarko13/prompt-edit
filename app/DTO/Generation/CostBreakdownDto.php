<?php

namespace App\Dto\Generation;

use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;

class CostBreakdownDto extends Data
{
    #[Computed]
    public readonly string $total;

    public function __construct(
        public readonly string $promptCost,
        public readonly string $imagesCost,
        public readonly string $outputCost,
        public readonly string $reasoningCost
    ) {
        $this->total = bcadd(bcadd(bcadd($this->promptCost, $this->imagesCost), $this->outputCost), $this->reasoningCost);
    }
}
