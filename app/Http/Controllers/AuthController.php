<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Repositories\ServiceResponse;
use App\Repositories\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware("guest", except: ["asyncLogout"]),
            new Middleware("auth", only: ["asyncLogout"]),
        ];
    }

    public function register(): Response
    {
        return Inertia::render("Guest/Register");
    }

    public function login(): Response
    {
        return Inertia::render("Guest/Login");
    }

    public function asyncRegister(RegisterRequest $request): JsonResponse
    {
        return UserService::register($request->input("name"), $request->input("email"), $request->input("password"))->toAsyncResponse();
    }


    public function asyncLogin(LoginRequest $request): JsonResponse
    {
        return UserService::login($request->input("email"), $request->input("password"))->toAsyncResponse();
    }

    public function asyncLogout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return (new ServiceResponse(data: ["success" => true]))->toAsyncResponse();
    }
}
