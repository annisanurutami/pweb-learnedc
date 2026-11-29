<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_siswa', function (Blueprint $table) {
            $table->id('presensi_id');
            $table->foreignId('jadwal_id')->constrained('jadwal_pelajaran', 'jadwal_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->date('tanggal');
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpha']);
            $table->timestamps();

            $table->unique(['jadwal_id', 'siswa_id', 'tanggal'], 'uniq_presensi_jadwal_siswa_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_siswa');
    }
};
