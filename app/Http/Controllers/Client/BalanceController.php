<?php

namespace App\Http\Controllers\Client;


use App\Http\Controllers\Base\BaseClientController;
use App\Repositories\ServiceResponse;
use Illuminate\Http\JsonResponse;

class BalanceController extends BaseClientController
{

    public function asyncBalances(): JsonResponse
    {
        return (new ServiceResponse(data: ["balances" => $this->user->balances]))->toAsyncResponse();
    }
}
