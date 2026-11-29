<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapel_tingkat_kelas', function (Blueprint $table) {
            $table->foreignId('mapel_id')->constrained('mata_pelajaran', 'mapel_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tingkat_kelas_id')->constrained('tingkat_kelas', 'tingkat_kelas_id')->cascadeOnDelete()->cascadeOnUpdate();

            $table->primary(['mapel_id', 'tingkat_kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel_tingkat_kelas');
    }
};
