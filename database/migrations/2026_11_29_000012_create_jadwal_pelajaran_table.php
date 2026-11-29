<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id('jadwal_id');
            $table->foreignId('kelas_id')->constrained('kelas', 'kelas_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('mapel_id')->constrained('mata_pelajaran', 'mapel_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('guru_id')->constrained('guru', 'guru_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran', 'tahun_ajaran_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->index(['kelas_id', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};
