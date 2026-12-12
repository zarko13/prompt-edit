<?php

use App\DTO\PixelForge\PricesDto;
use App\Repositories\PixelForge\PixelForgeService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'pixel_forge.api.base_url' => 'https://pixelforge.test/v1/',
        'pixel_forge.api.key' => 'test-key',
    ]);
});

test('returns nested prices DTOs with the provider rates preserved as strings', function () {
    $payload = json_decode(file_get_contents(base_path('tests/Fixtures/PixelForge/prices.json')), true, flags: JSON_THROW_ON_ERROR);
    Http::preventStrayRequests();
    Http::fake(['https://pixelforge.test/v1/pricing' => Http::response($payload)]);

    $response = PixelForgeService::getPrices();

    expect($response->errors)->toBeNull();
    $prices = $response->returnOrFail()->data['prices'];
    expect($prices)->toBeInstanceOf(PricesDto::class);
    expect($prices->rates->inputTextTokens)->toBe('5.00');
    expect($prices->rates->inputImageTokens)->toBe('10.00');
    expect($prices->rates->outputTokens)->toBe('40.00');
    expect($prices->rates->reasoningTokens)->toBe('12.50');
    expect($prices->tokens->output->high->landscape)->toBe(6450);
    expect($prices->tokens->reasoning->high->max)->toBe(8000);
    expect($prices->toArray())->toBe($payload);
    Http::assertSent(fn (Request $request): bool => $request->method() === 'GET'
        && $request->url() === 'https://pixelforge.test/v1/pricing'
        && $request->hasHeader('Authorization', 'Bearer test-key'));
});

test('returns an error without prices when the provider request fails', function () {
    Http::preventStrayRequests();
    Http::fake(['https://pixelforge.test/v1/pricing' => Http::response(['message' => 'Unavailable'], 503)]);

    $response = PixelForgeService::getPrices();

    expect($response->errors)->toBe(['Failed to get prices']);
    expect($response->data)->toBe([]);
    Http::assertSentCount(1);
});

test('returns an error when required rates are missing from the provider response', function () {
    $payload = json_decode(file_get_contents(base_path('tests/Fixtures/PixelForge/prices.json')), true, flags: JSON_THROW_ON_ERROR);
    unset($payload['rates']['input_text_tokens']);
    Http::preventStrayRequests();
    Http::fake(['https://pixelforge.test/v1/pricing' => Http::response($payload)]);

    $response = PixelForgeService::getPrices();

    expect($response->errors)->toBe(['Failed to get prices']);
    expect($response->data)->toBe([]);
    Http::assertSentCount(1);
});
