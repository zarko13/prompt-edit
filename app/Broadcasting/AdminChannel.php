<?php

namespace App\Broadcasting;

use App\Models\User;

class AdminChannel
{
    public function join(User $user): bool
    {
        return $user->is_admin;
    }
}
