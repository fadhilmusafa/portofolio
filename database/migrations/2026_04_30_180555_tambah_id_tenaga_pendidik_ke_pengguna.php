<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->foreignId('id_tenaga_pendidik')
                ->nullable()
                ->after('role')
                ->constrained('tenaga_pendidik')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_tenaga_pendidik');
        });
    }
};