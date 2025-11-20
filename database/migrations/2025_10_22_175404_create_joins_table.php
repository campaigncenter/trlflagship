<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('joins', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('email');
            $table->json('interests');
            $table->string('gift');
            $table->string('gift_card')->nullable()->index();
            $table->boolean('has_used_gift_card')->default(false);
            $table->boolean('wants_newsletter')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joins');
    }
};
