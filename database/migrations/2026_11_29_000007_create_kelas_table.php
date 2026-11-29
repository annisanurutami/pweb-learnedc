<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('kelas_id');
            $table->string('nama_kelas', 50);
            $table->foreignId('tingkat_kelas_id')->constrained('tingkat_kelas', 'tingkat_kelas_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusan', 'jurusan_id')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('wali_kelas_id')->nullable()->unique()->constrained('guru', 'guru_id')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
