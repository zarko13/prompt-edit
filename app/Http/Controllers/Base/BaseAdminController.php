<?php

namespace App\Http\Controllers\Base;

use App\Http\Middleware\AdminMiddleware;

class BaseAdminController extends BaseAuthController
{
    public static function middleware(): array
    {
        return [
            ...parent::middleware(),
            AdminMiddleware::class
        ];
    }
}
