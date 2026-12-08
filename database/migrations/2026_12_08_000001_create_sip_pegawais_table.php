<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sip_pegawais', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut')->nullable();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawais')->nullOnDelete();
            $table->string('nama', 180)->index();
            $table->string('nomor_sip', 120)->nullable()->index();
            $table->date('tanggal_mulai')->nullable();
            $table->string('tanggal_mulai_raw', 60)->nullable();
            $table->date('tanggal_berakhir')->nullable()->index();
            $table->string('tanggal_berakhir_raw', 60)->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sip_pegawais');
    }
};
