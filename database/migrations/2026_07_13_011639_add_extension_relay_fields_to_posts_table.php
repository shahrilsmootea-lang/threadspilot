<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cara B (posting melalui Chrome extension): tambah status 'menghantar' (post yang
     * di-claim oleh extension tapi belum sahkan berjaya) + claimed_at untuk kesan timeout.
     *
     * MODIFY COLUMN ENUM ialah sintaks khusus MySQL/MariaDB — SQLite (guna dalam ujian Pest)
     * tiada jenis ENUM asli, jadi kita cabang ikut driver.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('posts', function (Blueprint $table) {
                $table->string('status')->default('draf')->change();
            });
        } else {
            DB::statement("ALTER TABLE posts MODIFY COLUMN status ENUM('draf', 'dijadual', 'menghantar', 'diterbitkan', 'gagal') NOT NULL DEFAULT 'draf'");
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->timestamp('claimed_at')->nullable()->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('claimed_at');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE posts MODIFY COLUMN status ENUM('draf', 'dijadual', 'diterbitkan', 'gagal') NOT NULL DEFAULT 'draf'");
        }
    }
};
