<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->default('chip');
            $table->string('event_type');
            $table->string('external_id');
            $table->json('payload');
            $table->boolean('signature_valid')->default(false);
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'external_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
