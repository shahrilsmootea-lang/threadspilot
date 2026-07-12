<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('referral_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('amount_cents');
            $table->string('reason');
            $table->integer('balance_after_cents');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_credits');
    }
};
