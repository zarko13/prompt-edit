<?php

namespace Database\Seeders;

use App\Enum\User\Type;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{

    public function run(): void
    {
        User::firstOrCreate(
            [
                "email" => config("app.admin.email")
            ],
            [
                "name" => "Admin",
                "type" => Type::ADMIN,
                "password" => config("app.admin.password")
            ]
        );
    }
}
