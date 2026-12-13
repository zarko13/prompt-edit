<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, "index"]);

Route::get("register", [AuthController::class, "register"]);
Route::post("async/register", [AuthController::class, "asyncRegister"]);

Route::get("login", [AuthController::class, "login"])->name("login");
Route::post("async/login", [AuthController::class, "asyncLogin"]);

Route::post("async/logout", [AuthController::class, "asyncLogout"]);


Route::get("dashboard", [DashboardController::class, "index"]);
