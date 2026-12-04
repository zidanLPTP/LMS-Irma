<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah dukungan tipe materi h5p dan kolom url_h5p pada tabel materi.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE materi MODIFY COLUMN tipe ENUM('pdf', 'youtube', 'h5p') NOT NULL");
        }

        Schema::table('materi', function (Blueprint $table) {
            $table->string('url_h5p', 500)->nullable()->after('url_youtube');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('materi', function (Blueprint $table) {
            $table->dropColumn('url_h5p');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE materi MODIFY COLUMN tipe ENUM('pdf', 'youtube') NOT NULL");
        }
    }
};
