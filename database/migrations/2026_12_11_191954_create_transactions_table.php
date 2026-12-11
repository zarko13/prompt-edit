<?php

use App\Constants\Number;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->nullable()->constrained("users");
            $table->foreignId("from_balance_id")->nullable()->constrained("balances");
            $table->foreignId("to_balance_id")->nullable()->constrained("balances");
            $table->decimal("amount", 30, Number::PRECISION);
            $table->integer("type");
            $table->morphs('transactionable');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
