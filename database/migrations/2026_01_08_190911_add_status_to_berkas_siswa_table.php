<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berkas_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('berkas_siswa', 'status')) {
                $table->string('status')->default('Belum Lengkap');
            }
        });
    }

    public function down(): void
    {
        Schema::table('berkas_siswa', function (Blueprint $table) {
            if (Schema::hasColumn('berkas_siswa', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
