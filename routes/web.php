<?php

use App\Http\Controllers\Admin\BalanceController as AdminBalanceController;
use App\Http\Controllers\Admin\CreditController as AdminCreditController;
use App\Http\Controllers\Admin\GenerationController as AdminGenerationController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebhookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client\BalanceController;
use App\Http\Controllers\Client\CreditController;
use App\Http\Controllers\Client\GenerationController;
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

Route::get("async/balances", [BalanceController::class, "asyncBalances"]);

Route::get("generations", [GenerationController::class, "index"]);
Route::get("generations/{id}", [GenerationController::class, "show"]);
Route::get("async/generation-dashboard-stats", [GenerationController::class, "asyncDashboardStats"]);
Route::get("async/recent-generations", [GenerationController::class, "asyncRecentGenerations"]);
Route::post("async/estimate-generation", [GenerationController::class, "asyncEstimateGenration"]);
Route::post("async/create-generation", [GenerationController::class, "asyncCreateGenration"]);

Route::get("credits", [CreditController::class, "index"]);
Route::post("async/credit-balance", [CreditController::class, "asyncCreditBalance"]);

Route::prefix("admin")->group(function () {
    Route::get("users", [UserController::class, "index"]);
    Route::get("users/{id}", [UserController::class, "show"]);
    Route::get("async/users", [UserController::class, "asyncUsers"]);

    Route::get("credits", [AdminCreditController::class, "index"]);
    Route::get("credits/{id}", [AdminCreditController::class, "show"]);

    Route::get("webhooks", [WebhookController::class, "index"]);
    Route::get("webhooks/{id}", [WebhookController::class, "show"]);

    Route::get("transactions", [TransactionController::class, "index"]);

    Route::get("generations", [AdminGenerationController::class, "index"]);
    Route::get("generations/{id}", [AdminGenerationController::class, "show"]);
    Route::get("async/generations-provider-report", [AdminGenerationController::class, "asyncGenerationsProviderReport"]);
    Route::get("async/generations-report", [AdminGenerationController::class, "asyncGenerationsReport"]);

    Route::get("async/balances-sum", [AdminBalanceController::class, "asyncBalancesSum"]);
});
