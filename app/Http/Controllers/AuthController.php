<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Repositories\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('guest')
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
}
