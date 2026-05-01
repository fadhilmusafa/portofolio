<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_siswa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_siswa')
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->foreignId('id_kelas')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->foreignId('id_mata_pelajaran')
                ->constrained('mata_pelajaran')
                ->cascadeOnDelete();

            $table->foreignId('id_jenis_nilai')
                ->constrained('jenis_nilai')
                ->cascadeOnDelete();

            $table->foreignId('id_tenaga_pendidik')
                ->constrained('tenaga_pendidik')
                ->cascadeOnDelete();

            $table->decimal('nilai', 5, 2)->default(0);
            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique([
                'id_siswa',
                'id_kelas',
                'id_mata_pelajaran',
                'id_jenis_nilai',
                'tahun_ajaran',
                'semester'
            ], 'nilai_siswa_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_siswa');
    }
};