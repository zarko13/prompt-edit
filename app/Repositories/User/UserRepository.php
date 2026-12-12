<?php

namespace App\Repositories\User;

use App\Models\User;

class UserRepository
{
    public static function getUserByEmail(string $email): User|null
    {
        return User::where("email", $email)->first();
    }
}
