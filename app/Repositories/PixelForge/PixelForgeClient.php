<?php

namespace App\Repositories\PixelForge;

use App\Models\Generation;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PixelForgeClient
{
    private static function getClient(): PendingRequest
    {
        return Http::baseUrl(config("pixel_forge.api.base_url"))
            ->withToken(config("pixel_forge.api.key"))
            ->acceptJson()
            ->asJson();
    }

    private static function processResponse(Response $response, bool $logResult = true): array
    {
        if ($logResult) {
            Log::info("Pixel Forge response:", ["data" => $response->json()]);
        }

        $response = [
            "data" => $response->json(),
            "success" => $response->successful(),
        ];

        return $response;
    }

    public static function getPrices(): array
    {
        $client = self::getClient();

        $response = $client->get("pricing");

        return self::processResponse($response);
    }

    public static function getUsage(Carbon $startDate, Carbon $endDate): array
    {
        $client = self::getClient();

        $response = $client->get("usage", [
            "start_date" => $startDate->toDateString(),
            "end_date" => $endDate->toDateString()
        ]);

        return self::processResponse($response);
    }

    public static function createGeneration(Generation $generation): array
    {
        $client = self::getClient();
        $response = $client->withHeaders(["Idempotency-Key" => $generation->reference->toString()])
            ->post("generations", [
                "prompt" => $generation->prompt,
                "size" => $generation->size->value,
                "quality" => $generation->quality->value,
                "reference_images" => $generation->reference_images ? $generation->reference_images : [],
                "metadata" => ["reference" => $generation->reference],
            ]);

        return self::processResponse($response);
    }
}
