<?php

namespace App\Console\Commands;

use App\Services\SipExcelImporter;
use Illuminate\Console\Command;

class ImportSipExcel extends Command
{
    protected $signature = 'simpeg:import-sip {file : Path absolut ke file .xlsx rekapan SIP} {--replace : Hapus data SIP lama sebelum impor}';

    protected $description = 'Impor data Rekapan SIP Pegawai dari file Excel (.xlsx) ke tabel sip_pegawais';

    public function handle(SipExcelImporter $importer): int
    {
        $file = (string) $this->argument('file');
        $replace = (bool) $this->option('replace');

        $result = $importer->import($file, $replace);

        $this->info("Impor selesai: {$result['imported']} baru, {$result['updated']} diperbarui, {$result['matched_pegawai']} cocok dengan master pegawai, {$result['skipped']} dilewati, {$result['unparsed_dates']} tanggal tidak terbaca.");

        return self::SUCCESS;
    }
}
