<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_mata_pelajaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_tenaga_pendidik')
                ->constrained('tenaga_pendidik')
                ->cascadeOnDelete();

            $table->foreignId('id_mata_pelajaran')
                ->constrained('mata_pelajaran')
                ->cascadeOnDelete();

            $table->foreignId('id_kelas')
                ->nullable()
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();

            $table->unique([
                'id_tenaga_pendidik',
                'id_mata_pelajaran',
                'id_kelas',
                'tahun_ajaran',
                'semester'
            ], 'guru_mapel_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_mata_pelajaran');
    }
};