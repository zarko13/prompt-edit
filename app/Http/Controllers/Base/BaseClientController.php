<?php

namespace App\Http\Controllers\Base;

use App\Http\Middleware\ClientMiddleware;

class BaseClientController extends BaseAuthController
{
    public static function middleware(): array
    {
        return [
            ...parent::middleware(),
            ClientMiddleware::class
        ];
    }
}
