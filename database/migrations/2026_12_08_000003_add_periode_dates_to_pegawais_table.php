<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->date('tanggal_masuk_rs')->nullable()->index()->after('status_aktif');
            $table->date('tanggal_nonaktif')->nullable()->index()->after('tanggal_masuk_rs');
        });
    }

    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn(['tanggal_masuk_rs', 'tanggal_nonaktif']);
        });
    }
};
