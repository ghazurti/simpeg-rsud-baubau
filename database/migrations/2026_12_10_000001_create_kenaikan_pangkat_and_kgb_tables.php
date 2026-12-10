<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kenaikan_pangkats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->string('jenis_kp', 60)->default('Reguler');
            $table->string('gol_ruang_lama', 15)->nullable();
            $table->string('pangkat_lama', 100)->nullable();
            $table->date('tmt_golongan_lama')->nullable();
            $table->string('gol_ruang_baru', 15)->nullable();
            $table->string('pangkat_baru', 100)->nullable();
            $table->date('tmt_kp_berikutnya')->nullable()->index();
            $table->string('periode_kp', 40)->nullable();
            $table->string('status', 30)->default('Terjadwal')->index();
            $table->string('nomor_sk', 120)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->string('file_sk_pdf', 255)->nullable();
            $table->boolean('synced_to_pegawai')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kenaikan_gaji_berkalas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->string('nomor_surat', 120)->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->string('gol_ruang', 15)->nullable();
            $table->string('pangkat', 100)->nullable();
            $table->date('tmt_kgb_lama')->nullable();
            $table->date('tmt_kgb_baru')->nullable()->index();
            $table->date('tmt_kgb_berikutnya')->nullable();
            $table->unsignedSmallInteger('mk_lama_tahun')->default(0);
            $table->unsignedSmallInteger('mk_lama_bulan')->default(0);
            $table->unsignedSmallInteger('mk_baru_tahun')->default(0);
            $table->unsignedSmallInteger('mk_baru_bulan')->default(0);
            $table->unsignedBigInteger('gaji_pokok_lama')->nullable();
            $table->unsignedBigInteger('gaji_pokok_baru')->nullable();
            $table->string('dasar_sk_lama', 200)->nullable();
            $table->string('status', 30)->default('Terjadwal')->index();
            $table->string('file_sk_pdf', 255)->nullable();
            $table->boolean('synced_to_pegawai')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kenaikan_gaji_berkalas');
        Schema::dropIfExists('kenaikan_pangkats');
    }
};
