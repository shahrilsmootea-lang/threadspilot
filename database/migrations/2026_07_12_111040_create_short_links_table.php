<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('short_links', function (Blueprint $table) {
            $table->id();
            $table->string('code', 8)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->text('destination_url');
            $table->unsignedInteger('clicks_count')->default(0);
            $table->timestamps();
        });

        // Lengkapkan rujukan bulat posts.short_link_id -> short_links.id (jadual short_links baru wujud di sini).
        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('short_link_id')->references('id')->on('short_links')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['short_link_id']);
        });

        Schema::dropIfExists('short_links');
    }
};
