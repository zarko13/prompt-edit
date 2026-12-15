<?php

namespace App\Repositories\Balance;

use App\Enum\Balance\Type;
use App\Enum\Transaction\Type as TransactionType;
use App\Events\BalanceUpdated;
use App\Models\Balance;
use App\Models\Transaction;
use App\Models\User;
use App\Repositories\ServiceResponse;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BalanceService
{
    public static function createUserBalances(User $user): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            DB::beginTransaction();

            self::createUserBalance($user, Type::AVAILABLE)->returnOrFail();
            self::createUserBalance($user, Type::RESERVATION)->returnOrFail();

            DB::commit();


            $data['success'] = true;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error('Failed to create user balances.Error:' . $error);
            $errors[] = 'Failed to create user balances';
        }

        return new ServiceResponse($errors, $data);
    }

    private static function createUserBalance(User $user, Type $type): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {

            $balance = Balance::create([
                "user_id" => $user->id,
                "balance" => 0,
                "type" => $type
            ]);


            $data['balance'] = $balance;
        } catch (Exception $error) {
            Log::error('Failed to create user balance.Error:' . $error);
            $errors[] = 'Failed to create user balance';
        }

        return new ServiceResponse($errors, $data);
    }

    public static function storeTxAndUpdateBalances(Model $model, string|float $amount, TransactionType $type, ?Balance $fromBalance = null, ?Balance $toBalance = null, ?User $user = null): ServiceResponse
    {
        $errors = null;
        $data = [];

        try {
            if(!$fromBalance && !$toBalance) {
                return new ServiceResponse(["One balance must be specified"], $data);
            }

            $amount = bcmul($amount, 1);
            if($amount <= 0) {
                return new ServiceResponse(["Amount must be grater than 0"], $data);
            }


            if($fromBalance){
                $fromBalance->refresh();
                if($fromBalance->balance < $amount){
                    return new ServiceResponse(["Insufficient balance"], $data);
                }

            }

            DB::beginTransaction();

            $transaction = Transaction::create([
                "user_id" => $user?->id,
                "from_balance_id" => $fromBalance?->id,
                "to_balance_id" => $toBalance?->id,
                "amount" => $amount,
                "type" => $type,
                "transactionable_id" => $model->id,
                "transactionable_type" => $model::class
            ]);

            if($fromBalance){
                $fromBalance->decrement("balance", $amount);
                BalanceUpdated::dispatch($fromBalance);
            }

            if($toBalance){
                $toBalance->increment("balance", $amount);
                BalanceUpdated::dispatch($toBalance);
            }


            DB::commit();


            $data['transaction'] = $transaction;
        } catch (Exception $error) {
            DB::rollBack();
            Log::error('Failed to store tx and update balances.Error:' . $error);
            $errors[] = 'Failed to store tx and update balances';
        }

        return new ServiceResponse($errors, $data);
    }
}
