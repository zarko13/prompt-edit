<?php

use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Repositories\Generation\GenerationService;
use Illuminate\Support\Facades\Http;

test('calculates an estimate from typed provider prices and only exposes the total', function () {
    config([
        'pixel_forge.api.base_url' => 'https://pixelforge.test/v1/',
        'pixel_forge.api.key' => 'test-key',
    ]);
    $payload = json_decode(file_get_contents(base_path('tests/Fixtures/PixelForge/prices.json')), true, flags: JSON_THROW_ON_ERROR);
    Http::preventStrayRequests();
    Http::fake(['https://pixelforge.test/v1/pricing' => Http::response($payload)]);

    $response = GenerationService::estimateGenration('test', Size::LANDSCAPE, Quality::HIGH, ['https://example.com/reference.png']);

    expect($response->errors)->toBeNull();
    $estimate = $response->returnOrFail()->data['estimate'];
    expect($estimate->costs->providerCost)->toBe("0.365660000000");
    expect($estimate->costs->profit)->toBe("0.091415000000");
    expect($estimate->costs->total)->toBe("0.457075000000");
    expect($estimate->costs->markupPercentage)->toBe(25.0);
    expect($estimate->toArray())->toBe(["costs" => ["total" => "0.457075000000"]]);
    Http::assertSentCount(1);
});
