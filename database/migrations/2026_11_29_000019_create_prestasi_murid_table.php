<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi_murid', function (Blueprint $table) {
            $table->id('prestasi_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('nama_prestasi', 150);
            $table->enum('tingkat', ['Sekolah', 'Kota', 'Provinsi', 'Nasional']);
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi_murid');
    }
};
