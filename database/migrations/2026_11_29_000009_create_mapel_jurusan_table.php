<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapel_jurusan', function (Blueprint $table) {
            $table->foreignId('mapel_id')->constrained('mata_pelajaran', 'mapel_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('jurusan_id')->constrained('jurusan', 'jurusan_id')->cascadeOnDelete()->cascadeOnUpdate();

            $table->primary(['mapel_id', 'jurusan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel_jurusan');
    }
};
