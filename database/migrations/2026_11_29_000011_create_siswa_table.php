<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('siswa_id');
            $table->string('nisn', 10)->unique();
            $table->string('nama_siswa', 100);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->foreignId('kelas_id')->nullable()->constrained('kelas', 'kelas_id')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran', 'tahun_ajaran_id')->nullOnDelete()->cascadeOnUpdate();
            $table->string('foto_profil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
