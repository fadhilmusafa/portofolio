<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('nilai_siswa', 'status')) {
                $table->string('status')->default('draft')->after('keterangan');
                $table->timestamp('submitted_at')->nullable()->after('status');
                $table->timestamp('locked_at')->nullable()->after('submitted_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('nilai_siswa', function (Blueprint $table) {
            if (Schema::hasColumn('nilai_siswa', 'status')) {
                $table->dropColumn(['status', 'submitted_at', 'locked_at']);
            }
        });
    }
};
