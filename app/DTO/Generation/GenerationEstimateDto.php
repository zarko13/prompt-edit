<?php

namespace App\Dto\Generation;


use App\DTO\PixelForge\PricesDto;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Data;

class GenerationEstimateDto extends Data
{
    public function __construct(
        #[Hidden]
        public readonly TokenBreakdownDto $tokens,
        public readonly EstimatedCostBreakdownDto $costs,
        #[Hidden]
        public readonly PricesDto $prices
    ) {}
}
