<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom umpan balik saat jawaban salah pada tabel soal.
     */
    public function up(): void
    {
        Schema::table('soal', function (Blueprint $table) {
            $table->text('umpan_balik_salah')->nullable()->after('pertanyaan');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('soal', function (Blueprint $table) {
            $table->dropColumn('umpan_balik_salah');
        });
    }
};
