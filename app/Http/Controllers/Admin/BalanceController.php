<?php

namespace App\Http\Controllers\Admin;

use App\Enum\Balance\Type;
use App\Http\Controllers\Base\BaseAdminController;
use App\Repositories\Balance\BalanceRepository;
use App\Repositories\ServiceResponse;
use Illuminate\Http\JsonResponse;

class BalanceController extends BaseAdminController
{

    public function asyncBalancesSum(): JsonResponse
    {
        $data = [];

        foreach (Type::cases() as $case) {
            $data[] = [
                "key" => $case->value,
                "label" => $case->label(),
                "balance" => BalanceRepository::getBalancesSumByType($case)
            ];
        }

        return (new ServiceResponse(null, $data))->toAsyncResponse();

    }
}
