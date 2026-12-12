<?php

namespace App\DTO\PixelForge;

use Spatie\LaravelData\Data;

class PricesDto extends Data
{
    public function __construct(
        public readonly TokenRatesDto $rates,
        public readonly TokenConfigDto $tokens,
    ) {}
}
