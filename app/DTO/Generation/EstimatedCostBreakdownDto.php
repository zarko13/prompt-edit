<?php

namespace App\DTO\Generation;

use App\Constants\Number;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\Hidden;

class EstimatedCostBreakdownDto extends CostBreakdownDto
{
    #[Hidden, Computed]
    public readonly float $markupPercentage;

    #[Hidden, Computed]
    public readonly string $profit;

    #[Computed]
    public readonly string $total;

    public function __construct(
        string $promptCost,
        string $imagesCost,
        string $outputCost,
        string $reasoningCost
    ) {
        parent::__construct($promptCost, $imagesCost, $outputCost, $reasoningCost);

        $this->markupPercentage = Number::MARKUP_PERCENTAGE;
        $this->profit = bcdiv(bcmul($this->providerCost, $this->markupPercentage), 100);
        $this->total = bcadd($this->providerCost, $this->profit);
    }

    public static function fromCosts(CostBreakdownDto $costs): self
    {
        return new self($costs->promptCost, $costs->imagesCost, $costs->outputCost, $costs->reasoningCost);
    }
}
