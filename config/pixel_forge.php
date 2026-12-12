<?php

return [

    "api" => [
        "base_url" => env("PIXEL_FORGE_API_BASE_URL", "https://pixelforge.promptedit.dev/v1/"),
        "key" => env("PIXEL_FORGE_API_KEY")
    ],
    "webhook" => [
        "secret" => env("PIXEL_FORGE_WEBHOOK_SECRET")
    ]
];
