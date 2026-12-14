<?php

namespace App\Repositories\Credit;

use App\Enum\Balance\Type;
use App\Enum\Transaction\Type as TransactionType;
use App\Models\Credit;
use App\Models\User;
use App\Repositories\Balance\BalanceRepository;
use App\Repositories\Balance\BalanceService;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreditService
{
    public static function processCredit(User $user, string|float $amount): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $amount = bcmul($amount, 1);
            if($amount <= 0) {
                return new ServiceResponse(["Amount must be grater than 0"], $data);
            }

            $balance = BalanceRepository::getClientBalanceOrFail($user, Type::AVAILABLE);

            DB::beginTransaction();

            $credit = Credit::create([
                "user_id" => $user->id,
                "amount" => $amount
            ]);

            BalanceService::storeTxAndUpdateBalances($credit, $amount, TransactionType::CREDIT, null, $balance, $user)->returnOrFail();

            DB::commit();


            $data['success'] = true;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error('Failed to process credit.Error:' . $error);
            $errors[] = 'Failed to process credit';
        }

        return new ServiceResponse($errors, $data);
    }
}
