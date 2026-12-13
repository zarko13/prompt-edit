<?php

namespace App\Repositories\Webhook;

use App\Models\Webhook;

class WebhookRepository
{
    public static function getWebhookByReference(string $reference): Webhook|null
    {
        return Webhook::where("reference", $reference)->first();
    }
}
