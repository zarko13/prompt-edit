<?php

namespace App\Http\Controllers\Api\Webhook;

use App\Http\Controllers\Controller;
use App\Http\Middleware\VerifyPixelForgeWebhookSignature;
use App\Http\Requests\PixelForgeWebhookRequest;
use App\Repositories\Webhook\WebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class PixelForgeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [VerifyPixelForgeWebhookSignature::class];
    }

    public function processWebhook(PixelForgeWebhookRequest $request): JsonResponse
    {

        return WebhookService::processWebhook($request->input())->toAsyncResponse();
    }
}
