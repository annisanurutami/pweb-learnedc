<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensi_siswa', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->constrained('kelas', 'kelas_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('jadwal_id')->nullable()->change();
            $table->unique(['kelas_id', 'siswa_id', 'tanggal'], 'uniq_presensi_kelas_siswa_tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('presensi_siswa', function (Blueprint $table) {
            $table->dropUnique('uniq_presensi_kelas_siswa_tanggal');
            $table->dropConstrainedForeignId('kelas_id');
            $table->foreignId('jadwal_id')->nullable(false)->change();
        });
    }
};
