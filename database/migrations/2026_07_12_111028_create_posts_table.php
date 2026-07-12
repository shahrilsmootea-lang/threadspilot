<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('threads_account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('niche_id')->nullable()->constrained()->nullOnDelete();
            $table->text('caption');
            $table->text('hook')->nullable();
            $table->json('hashtags')->nullable();
            $table->enum('language', ['bm', 'en', 'rojak'])->default('rojak');
            $table->enum('tone', ['santai', 'hardsell', 'lucu', 'formal'])->default('santai');
            $table->enum('length', ['pendek', 'sederhana', 'panjang'])->default('sederhana');
            $table->string('link_original')->nullable();
            // FK ke short_links ditambah dalam migration create_short_links_table (rujukan bulat).
            $table->unsignedBigInteger('short_link_id')->nullable();
            $table->enum('status', ['draf', 'dijadual', 'diterbitkan', 'gagal'])->default('draf');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->string('threads_post_id')->nullable();
            $table->text('failure_reason')->nullable();
            $table->unsignedTinyInteger('retry_count')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
