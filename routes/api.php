<?php

use App\Http\Controllers\Api\Webhook\PixelForgeController;
use Illuminate\Support\Facades\Route;

Route::prefix('webhooks')->group(function () {
    Route::post('pixelforge', [PixelForgeController::class, 'processWebhook']);
});
