<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa_kelas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_siswa')
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->foreignId('id_kelas')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->string('tahun_ajaran')->nullable();
            $table->string('semester')->nullable();

            $table->boolean('status_aktif')->default(true);

            $table->timestamps();

            $table->unique(['id_siswa', 'id_kelas', 'tahun_ajaran', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa_kelas');
    }
};