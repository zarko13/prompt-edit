<?php

namespace App\DTO\Generation;

use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\Hidden;

class ActualCostBreakdownDto extends CostBreakdownDto
{
    #[Hidden, Computed]
    public readonly string $profit;

    public function __construct(
        string $promptCost,
        string $imagesCost,
        string $outputCost,
        string $reasoningCost,
        public readonly string $total
    ) {
        parent::__construct($promptCost, $imagesCost, $outputCost, $reasoningCost);

        $this->profit = bcsub($this->total, $this->providerCost);
    }

    public static function fromCosts(CostBreakdownDto $costs, string $captureAmount): self
    {
        return new self($costs->promptCost, $costs->imagesCost, $costs->outputCost, $costs->reasoningCost, $captureAmount);
    }
}
