<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_golongans', function (Blueprint $table) {
            $table->id();
            $table->string('gol_ruang', 10)->unique(); // I/a .. IV/e
            $table->string('pangkat', 100);
            $table->integer('kode')->index(); // 11 .. 45
            $table->timestamps();
        });

        Schema::create('master_jabatan_strukturals', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut')->nullable();
            $table->string('nama_jabatan', 150);
            $table->string('eselon', 10)->nullable();
            $table->integer('kode_eselon')->nullable();
            $table->timestamps();
        });

        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut_dbase')->nullable()->index();
            $table->string('nip_baru', 35)->nullable()->index();
            $table->string('nip_lama', 35)->nullable();
            $table->string('nik', 30)->nullable();
            $table->string('nama', 150)->index();
            $table->string('agama', 30)->nullable();
            $table->string('npwp', 40)->nullable();
            $table->string('gol_ruang', 10)->nullable()->index();
            $table->integer('kode_golongan')->nullable()->index();
            $table->string('pangkat', 80)->nullable();
            $table->string('tmt_golongan_raw', 30)->nullable();
            $table->date('tmt_golongan')->nullable();
            $table->string('eselon', 20)->nullable();
            $table->string('kode_eselon', 20)->nullable();
            $table->string('tmt_jabatan_raw', 30)->nullable();
            $table->date('tmt_jabatan')->nullable();
            $table->integer('mk_tahun')->default(0);
            $table->integer('mk_bulan')->default(0);
            $table->string('latihan_nama', 150)->nullable();
            $table->string('latihan_tahun', 20)->nullable();
            $table->string('latihan_jam', 20)->nullable();
            $table->string('pendidikan_nama', 150)->nullable();
            $table->string('pendidikan_lulus_tahun', 20)->nullable();
            $table->string('pendidikan_tk', 30)->nullable()->index();
            $table->string('pendidikan_lengkap', 180)->nullable();
            $table->string('jenis_kelamin', 5)->nullable()->index(); // L / P
            $table->integer('tahun_lahir')->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->string('tanggal_lahir_raw', 30)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('catatan_mutasi', 255)->nullable();
            $table->string('no_karpeg', 50)->nullable();
            $table->string('no_karsu_karsi', 50)->nullable();
            $table->string('sumpah_pns', 30)->nullable();
            $table->string('no_telp', 40)->nullable();
            $table->string('jabatan_nama', 150)->nullable();
            $table->string('jabatan_jenis', 40)->nullable()->index(); // Struktural / Fungsional / Non Fungsional
            $table->string('tmt_cpns_raw', 30)->nullable();
            $table->date('tmt_cpns')->nullable();
            $table->string('tmt_pns_raw', 30)->nullable();
            $table->date('tmt_pns')->nullable();
            $table->string('penempatan', 150)->nullable()->index();
            $table->string('status_kepegawaian', 30)->default('PNS')->index(); // PNS / CPNS / PPPK / Kontrak
            $table->string('status_aktif', 30)->default('Aktif')->index(); // Aktif / Pindah / Pensiun / Meninggal
            $table->timestamps();
        });

        Schema::create('mutasi_pegawais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawais')->nullOnDelete();
            $table->integer('no_urut')->nullable();
            $table->string('nama', 150);
            $table->string('nip', 40)->nullable();
            $table->string('jenis_kelamin', 10)->nullable();
            $table->string('jenis_mutasi', 40)->index(); // Masuk / Keluar / Pensiun / Meninggal
            $table->string('masuk_dari', 150)->nullable();
            $table->string('keluar_ke', 150)->nullable();
            $table->boolean('is_meninggal')->default(false);
            $table->date('tanggal_mutasi')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_pegawais');
        Schema::dropIfExists('pegawais');
        Schema::dropIfExists('master_jabatan_strukturals');
        Schema::dropIfExists('master_golongans');
    }
};
