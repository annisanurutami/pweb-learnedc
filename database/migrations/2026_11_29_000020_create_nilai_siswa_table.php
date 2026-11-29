<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_siswa', function (Blueprint $table) {
            $table->id('nilai_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran', 'mapel_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran', 'tahun_ajaran_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('nilai_tugas', 5, 2)->default(0);
            $table->decimal('nilai_uts', 5, 2)->default(0);
            $table->decimal('nilai_uas', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['siswa_id', 'mapel_id', 'tahun_ajaran_id'], 'uniq_nilai_siswa_mapel_tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_siswa');
    }
};
