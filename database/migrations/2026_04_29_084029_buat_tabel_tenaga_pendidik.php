<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        	Schema::create('tenaga_pendidik', function (Blueprint $table) {
    $table->id();

    $table->unsignedInteger('no_urut')->nullable();

    $table->string('gelar_depan')->nullable();
    $table->string('nama_tanpa_gelar');
    $table->string('gelar_belakang')->nullable();
    $table->string('nama_lengkap');

    $table->string('kode_guru')->nullable();
    $table->string('tempat_lahir')->nullable();
    $table->string('tanggal_lahir_teks')->nullable();
    $table->date('tanggal_lahir')->nullable();

    $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
    $table->string('agama')->nullable();

    $table->string('jabatan_tugas')->nullable();
    $table->string('status_kepegawaian')->nullable();
    $table->string('nip_nuptk_pegawai_id')->nullable();
    $table->string('golongan_inpassing')->nullable();
    $table->string('tmt_menjadi_guru_tu')->nullable();

    $table->string('ijazah_terakhir')->nullable();
    $table->year('tahun_lulus')->nullable();
    $table->text('jurusan')->nullable();
    $table->text('bidang_studi_diajarkan')->nullable();

    $table->text('alamat_rumah')->nullable();

    $table->boolean('status_aktif')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
