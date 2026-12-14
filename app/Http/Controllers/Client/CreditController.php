<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Base\BaseClientController;
use App\Http\Requests\CreditBalanceRequest;
use App\Repositories\Credit\CreditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class CreditController extends BaseClientController
{
    public function index(Request $request): Response
    {
        $credits = $this->user->credits()->latest();
        if($request->filled("from_date")){
            $credits->where("created_at", ">=", Carbon::parse($request->input("from_date"))->startOfDay());
        }

        if($request->filled("to_date")){
            $credits->where("created_at", "<=", Carbon::parse($request->input("to_date"))->endOfDay());
        }
        return Inertia::render("Auth/Client/Credits", ["credits" => $credits->paginate(10)->withQueryString()]);
    }

    public function asyncCreditBalance(CreditBalanceRequest $request): JsonResponse
    {
        return CreditService::processCredit($this->user, $request->input("amount"))->toAsyncResponse();
    }
}
