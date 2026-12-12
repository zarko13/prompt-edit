<?php

namespace App\Http\Controllers\Base;

use App\Models\User;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class BaseAuthController implements HasMiddleware
{
    protected User $user;

    public function __construct()
    {
        $this->user = Auth::user();
    }

    public static function middleware(): array
    {
        return ['auth'];
    }
}
