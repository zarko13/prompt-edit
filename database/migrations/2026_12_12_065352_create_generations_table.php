<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained("users");
            $table->uuid("reference")->unique();
            $table->string("provider_reference")->nullable()->unique();
            $table->text("prompt");
            $table->string("size");
            $table->string("quality");
            $table->json("reference_images");
            $table->integer("status");
            $table->string("image_url")->nullable();
            $table->dateTime("image_url_expires_at")->nullable();
            $table->dateTime("completed_at")->nullable();
            $table->decimal("markup_percentage", 8, 2);
            $table->json("error")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generations');
    }
};
