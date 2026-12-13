<?php

use App\Constants\Number;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generation_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId("generation_id")->constrained("generations");
            $table->integer("type");
            $table->integer("prompt_tokens");
            $table->decimal("prompt_rate", 30, Number::PRECISION);
            $table->decimal("prompt_cost", 30, Number::PRECISION);
            $table->integer("images_tokens");
            $table->decimal("images_rate", 30, Number::PRECISION);
            $table->decimal("images_cost", 30, Number::PRECISION);
            $table->integer("output_tokens");
            $table->decimal("output_rate", 30, Number::PRECISION);
            $table->decimal("output_cost", 30, Number::PRECISION);
            $table->integer("reasoning_tokens");
            $table->decimal("reasoning_rate", 30, Number::PRECISION);
            $table->decimal("reasoning_cost", 30, Number::PRECISION);
            $table->integer("tokens");
            $table->decimal("provider_cost", 30, Number::PRECISION);
            $table->decimal("profit", 30, Number::PRECISION);
            $table->decimal("total", 30, Number::PRECISION);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generation_breakdowns');
    }
};
