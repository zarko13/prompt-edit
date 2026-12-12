<?php

use App\DTO\PixelForge\TokenConfigDto;
use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;

test('selects provider token estimates using quality and size enums', function (
    Quality $quality,
    Size $size,
    int $expectedOutputTokens,
    int $expectedMinReasoningTokens,
    int $expectedMaxReasoningTokens,
) {
    $payload = [
        'characters_per_text_token' => 4,
        'text_token_variance' => 0.15,
        'per_reference_image' => 765,
        'output' => [
            'low' => ['1024x1024' => 280, '1536x1024' => 420, '1024x1536' => 421],
            'medium' => ['1024x1024' => 1100, '1536x1024' => 1650, '1024x1536' => 1651],
            'high' => ['1024x1024' => 4300, '1536x1024' => 6450, '1024x1536' => 6451],
        ],
        'reasoning' => [
            'low' => ['min' => 0, 'max' => 500],
            'medium' => ['min' => 200, 'max' => 2000],
            'high' => ['min' => 1000, 'max' => 8000],
        ],
    ];

    $config = TokenConfigDto::from($payload);

    expect($config->output->forQuality($quality)->forSize($size))->toBe($expectedOutputTokens);
    expect($config->reasoning->forQuality($quality)->min)->toBe($expectedMinReasoningTokens);
    expect($config->reasoning->forQuality($quality)->max)->toBe($expectedMaxReasoningTokens);
    expect($config->charactersPerTextToken)->toBe(4);
    expect($config->textTokenVariance)->toBe(0.15);
    expect($config->perReferenceImage)->toBe(765);
    expect($config->toArray())->toBe($payload);
})->with([
    'low square' => [Quality::LOW, Size::SQUARE, 280, 0, 500],
    'low landscape' => [Quality::LOW, Size::LANDSCAPE, 420, 0, 500],
    'low portrait' => [Quality::LOW, Size::PORTRAIT, 421, 0, 500],
    'medium square' => [Quality::MEDIUM, Size::SQUARE, 1100, 200, 2000],
    'medium landscape' => [Quality::MEDIUM, Size::LANDSCAPE, 1650, 200, 2000],
    'medium portrait' => [Quality::MEDIUM, Size::PORTRAIT, 1651, 200, 2000],
    'high square' => [Quality::HIGH, Size::SQUARE, 4300, 1000, 8000],
    'high landscape' => [Quality::HIGH, Size::LANDSCAPE, 6450, 1000, 8000],
    'high portrait' => [Quality::HIGH, Size::PORTRAIT, 6451, 1000, 8000],
]);
