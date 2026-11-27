<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_jenis_tenagas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('no_urut')->default(1);
            $table->string('jenis_tenaga', 120);
            $table->string('kelompok_ringkas', 80)->default('Tenaga Kesehatan Lainnya');
            $table->unsignedInteger('jml_asn')->default(0);
            $table->unsignedInteger('jml_pppk')->default(0);
            $table->unsignedInteger('jml_paruh_waktu')->default(0);
            $table->unsignedInteger('jml_kontrak')->default(0);
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_jenis_tenagas');
    }
};
