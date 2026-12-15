<?php

namespace App\Repositories\Balance;

use App\Enum\Balance\Type;
use App\Models\Balance;
use App\Models\User;

class BalanceRepository
{
    public static function getPlatfromBalanceOrFail(): Balance {
        return Balance::whereNull("user_id")->where("type", Type::PLATFORM)->firstOrFail();
    }

    public static function getClientBalanceOrFail(User $user, Type $type): Balance {
        return Balance::where("user_id", $user->id)->where("type", $type)->firstOrFail();
    }

    public static function getBalancesSumByType(Type $type): float {
        return Balance::where("type", $type)->sum("balance");
    }
}
