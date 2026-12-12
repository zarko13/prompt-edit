<?php

namespace App\Dto\Generation;

use App\Constants\Number;
use App\DTO\PixelForge\PricesDto;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Data;

class GenerationEstimateDto extends Data
{
    #[Hidden, Computed]
    public readonly string $fee;

    #[Computed]
    public readonly string $total;

    public function __construct(
        #[Hidden]
        public readonly TokenBreakdownDto $tokens,
        #[Hidden]
        public readonly CostBreakdownDto $costs,
        #[Hidden]
        public readonly PricesDto $prices
    ) {
        $this->fee = bcdiv(bcmul($this->costs->total, Number::MARKUP_PERCENTAGE), 100);
        $this->total = bcadd($this->costs->total, $this->fee);
    }
}
