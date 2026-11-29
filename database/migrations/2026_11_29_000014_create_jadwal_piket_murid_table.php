<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_piket_murid', function (Blueprint $table) {
            $table->id('piket_murid_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']);
            $table->timestamps();

            $table->unique(['siswa_id', 'hari'], 'uniq_piket_murid_siswa_hari');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_piket_murid');
    }
};
