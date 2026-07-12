<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('threads_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('threads_user_id');
            $table->string('username');
            $table->text('access_token');
            $table->dateTime('token_expires_at');
            $table->enum('status', ['connected', 'expired', 'revoked'])->default('connected');
            $table->string('avatar_color')->nullable();
            $table->dateTime('connected_at');
            $table->timestamps();

            $table->unique(['user_id', 'threads_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('threads_accounts');
    }
};
