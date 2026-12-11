<?php

namespace Database\Seeders;

use App\Enum\Balance\Type;
use App\Models\Balance;
use Illuminate\Database\Seeder;

class PlatformBalanceSeeder extends Seeder
{
    public function run(): void
    {
        Balance::firstOrCreate(
            [
                "type" => Type::PLATFORM
            ],
            [
                "balance" => 0
            ]
        );
    }
}
