<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // nama_pelanggaran dan poin disimpan sebagai salinan (snapshot) agar catatan lama
        // tetap utuh walaupun jenis pelanggarannya diubah atau dihapus.
        Schema::create('pelanggaran_siswa', function (Blueprint $table) {
            $table->id('pelanggaran_id');
            $table->foreignId('siswa_id')->constrained('siswa', 'siswa_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('guru_piket_id')->nullable()->constrained('guru', 'guru_id')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('jenis_pelanggaran_id')->nullable()->constrained('jenis_pelanggaran', 'jenis_pelanggaran_id')->nullOnDelete()->cascadeOnUpdate();
            $table->string('nama_pelanggaran', 150);
            $table->unsignedInteger('poin')->default(0);
            $table->date('tanggal');
            $table->timestamps();

            $table->index(['siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_siswa');
    }
};
