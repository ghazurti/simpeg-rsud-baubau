<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use App\Models\RekapJenisTenaga as RekapModel;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class RekapJenisTenaga extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Rekap Jenis Tenaga';

    protected static ?string $title = 'Rekap Data Pegawai Per Jenis Tenaga (Otomatis)';

    protected static ?int $navigationSort = 8;

    protected static ?string $slug = 'rekap-jenis-tenaga';

    protected static string $view = 'filament.pages.rekap-jenis-tenaga';

    public string $mode = 'rincian'; // 'rincian' (36) | 'ringkas' (9)

    public bool $showSettings = false;

    public string $bulan = '';

    public int $tahun = 2026;

    public string $tanggalCetak = '';

    public string $kotaTtd = 'Baubau';

    public string $jabatanTtd = 'Pembuat Daftar';

    public string $namaTtd = 'NUR FADHILAH, SKM.,MARS';

    public string $nipTtd = 'NIP. 19860312 200904 2 002';

    /** @var array<string, string> */
    public array $keteranganMap = [];

    public const BULAN_OPTIONS = [
        'Januari' => 'Januari',
        'Februari' => 'Februari',
        'Maret' => 'Maret',
        'April' => 'April',
        'Mei' => 'Mei',
        'Juni' => 'Juni',
        'Juli' => 'Juli',
        'Agustus' => 'Agustus',
        'September' => 'September',
        'Oktober' => 'Oktober',
        'November' => 'November',
        'Desember' => 'Desember',
    ];

    public const DEFINISI_TENAGA = [
        ['jenis' => 'Struktural', 'kelompok' => 'Struktural'],
        ['jenis' => 'Dokter Spesialis', 'kelompok' => 'Dokter Spesialis'],
        ['jenis' => 'Dokter Umum', 'kelompok' => 'Dokter Umum'],
        ['jenis' => 'Dokter Gigi', 'kelompok' => 'Dokter Gigi'],
        ['jenis' => 'Perawat', 'kelompok' => 'Perawat'],
        ['jenis' => 'Bidan', 'kelompok' => 'Bidan'],
        ['jenis' => 'Apoteker', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Asisten Apoteker', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Penata Anastesi', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Perawat Gigi', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Refraksi Optisien', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Radiografer', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Analis Laboratorium', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Perekam Medis', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Tenaga Fisioterapi', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Teknik Elektromedis', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Nutrisionis', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Kesehatan Masyarakat', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Teknik Kardiovaskuler', 'kelompok' => 'Tenaga Kesehatan Lainnya'],
        ['jenis' => 'Pelaksana Lainnya', 'kelompok' => 'Tenaga Non Kesehatan (Pelaksana)'],
        ['jenis' => 'Cleaning Service', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas Rumput', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Tukang Masak', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas Laundry', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas Keamanan / Satpam', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Supir Ambulance', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator Air', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator Gas', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator Genset', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator Listrik', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator IPAL', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Operator Bangunan', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas Gudang', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas Pemulasaran Jenazah', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Kurir Obat', 'kelompok' => 'Tenaga Teknis Lainnya'],
        ['jenis' => 'Petugas CSSD', 'kelompok' => 'Tenaga Teknis Lainnya'],
    ];

    public const KELOMPOK_ORDER = [
        'Struktural',
        'Dokter Spesialis',
        'Dokter Umum',
        'Dokter Gigi',
        'Perawat',
        'Bidan',
        'Tenaga Kesehatan Lainnya',
        'Tenaga Non Kesehatan (Pelaksana)',
        'Tenaga Teknis Lainnya',
    ];

    public function mount(): void
    {
        $now = now();
        $bulanIndo = array_values(self::BULAN_OPTIONS);
        $this->bulan = $bulanIndo[$now->month - 1] ?? 'Januari';
        $this->tahun = (int) $now->year;
        $this->tanggalCetak = $now->format('Y-m-d');

        $saved = RekapModel::pluck('keterangan', 'jenis_tenaga')->toArray();
        foreach (self::DEFINISI_TENAGA as $def) {
            $this->keteranganMap[$def['jenis']] = (string) ($saved[$def['jenis']] ?? '');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggle_settings')
                ->label(fn () => $this->showSettings ? 'Tutup Pengaturan' : 'Atur Keterangan & TTD')
                ->icon('heroicon-o-cog-6-tooth')
                ->color('gray')
                ->action(fn () => $this->showSettings = ! $this->showSettings),
            Action::make('cetak')
                ->label('Cetak Rekap')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];
    }

    public function simpanKeterangan(): void
    {
        foreach (self::DEFINISI_TENAGA as $idx => $def) {
            $ket = trim((string) ($this->keteranganMap[$def['jenis']] ?? ''));
            RekapModel::updateOrCreate(
                ['jenis_tenaga' => $def['jenis']],
                [
                    'no_urut' => $idx + 1,
                    'kelompok_ringkas' => $def['kelompok'],
                    'keterangan' => $ket !== '' ? $ket : null,
                ]
            );
        }

        $this->showSettings = false;

        Notification::make()
            ->title('Keterangan berhasil disimpan.')
            ->success()
            ->send();
    }

    public function getTanggalTtdFormattedProperty(): string
    {
        try {
            $dt = Carbon::parse($this->tanggalCetak);
            $bulanIndo = array_values(self::BULAN_OPTIONS);
            $namaBulan = $bulanIndo[$dt->month - 1] ?? $dt->format('F');
            return "{$this->kotaTtd}, {$dt->day} {$namaBulan} {$dt->year}";
        } catch (\Throwable) {
            return "{$this->kotaTtd}, {$this->tanggalCetak}";
        }
    }

    protected function classifyPegawai(Pegawai $p): string
    {
        $jab = mb_strtolower(trim((string) $p->jabatan_nama));
        $jns = mb_strtolower(trim((string) $p->jabatan_jenis));
        $pend = mb_strtolower(trim((string) ($p->pendidikan_lengkap ?: $p->pendidikan_nama)));
        $ruang = mb_strtolower(trim((string) $p->penempatan));
        $nama = mb_strtolower(trim((string) $p->nama));

        // 1. Struktural (PNS)
        if ($jns === 'struktural' || str_contains($jab, 'direktur') || str_contains($jab, 'kepala bagian') || str_contains($jab, 'kepala bidang') || str_contains($jab, 'kepala seksi') || str_contains($jab, 'kepala sub')) {
            return 'Struktural';
        }

        // 2. Dokter Gigi
        if (str_contains($jab, 'dokter gigi') || str_starts_with($nama, 'drg.')) {
            return 'Dokter Gigi';
        }

        // 3. Dokter Spesialis
        if (str_contains($jab, 'spesialis') || str_contains($pend, 'spesialis') || preg_match('/\bsp\.\s*[a-z]/i', $nama)) {
            return 'Dokter Spesialis';
        }

        // 4. Dokter Umum
        if (str_contains($jab, 'dokter') || str_starts_with($nama, 'dr.') || str_starts_with($nama, 'dr ')) {
            return 'Dokter Umum';
        }

        // 5. Perawat Gigi / Terapis Gigi / Teknik Gigi
        if (str_contains($jab, 'perawat gigi') || str_contains($jab, 'terapis gigi') || str_contains($jab, 'gigi')) {
            return 'Perawat Gigi';
        }

        // 6. Penata Anestesi
        if (str_contains($jab, 'anestesi') || str_contains($jab, 'anastesi')) {
            return 'Penata Anastesi';
        }

        // 7. Perawat
        if (str_contains($jab, 'perawat')) {
            return 'Perawat';
        }

        // 8. Bidan
        if (str_contains($jab, 'bidan')) {
            return 'Bidan';
        }

        // 9. Asisten Apoteker / Farmasi non-Apoteker
        if (str_contains($jab, 'asisten apoteker') || str_contains($jab, 'assiten apoteker') || str_contains($jab, 'petugas farmasi')) {
            if (str_contains($pend, 'apoteker') && ! str_contains($jab, 'asisten')) {
                return 'Apoteker';
            }
            return 'Asisten Apoteker';
        }

        // 10. Apoteker
        if (str_contains($jab, 'apoteker')) {
            return 'Apoteker';
        }

        // 11. Refraksi Optisien
        if (str_contains($jab, 'refraksi') || str_contains($jab, 'optisien')) {
            return 'Refraksi Optisien';
        }

        // 12. Radiografer
        if (str_contains($jab, 'radiografer')) {
            return 'Radiografer';
        }

        // 13. Analis Laboratorium / Pranata Lab
        if (str_contains($jab, 'laboratorium') || str_contains($jab, 'analis kesehatan') || str_contains($jab, 'analis lab')) {
            return 'Analis Laboratorium';
        }

        // 14. Perekam Medis
        if (str_contains($jab, 'rekam medis') || str_contains($jab, 'perekam med')) {
            return 'Perekam Medis';
        }

        // 15. Fisioterapi
        if (str_contains($jab, 'fisioterap')) {
            return 'Tenaga Fisioterapi';
        }

        // 16. Teknik Elektromedis
        if (str_contains($jab, 'elektromedis')) {
            return 'Teknik Elektromedis';
        }

        // 17. Nutrisionis
        if (str_contains($jab, 'nutrisionis') || str_contains($jab, 'gizi')) {
            return 'Nutrisionis';
        }

        // 18. Teknik Kardiovaskuler
        if (str_contains($jab, 'kardiovaskuler') || str_contains($jab, 'kardivaskuler')) {
            return 'Teknik Kardiovaskuler';
        }

        // 19. Kesehatan Masyarakat (Adminkes, Epidemiolog, Sanitarian, Promkes)
        if (str_contains($jab, 'kesehatan masyarakat') || str_contains($jab, 'administrator kesehatan') || str_contains($jab, 'administrasi kesehatan') || str_contains($jab, 'epidemiolog') || str_contains($jab, 'sanita')) {
            return 'Kesehatan Masyarakat';
        }

        // 20-36. Tenaga Teknis & Operasional
        if (str_contains($jab, 'cleaning') || str_contains($jns, 'kebersihan') && ! str_contains($jab, 'rumput')) {
            return 'Cleaning Service';
        }
        if (str_contains($jab, 'rumput')) {
            return 'Petugas Rumput';
        }
        if (str_contains($jab, 'masak') || (str_contains($jab, 'operator') && str_contains($ruang, 'gizi'))) {
            return 'Tukang Masak';
        }
        if (str_contains($jab, 'laundry') || str_contains($jab, 'cuci') || (str_contains($jab, 'operator') && (str_contains($ruang, 'laundry') || str_contains($ruang, 'binatu')))) {
            return 'Petugas Laundry';
        }
        if (str_contains($jab, 'satpam') || str_contains($jab, 'keamanan') || str_contains($jns, 'keamanan')) {
            return 'Petugas Keamanan / Satpam';
        }
        if (str_contains($jab, 'sopir') || str_contains($jab, 'supir') || str_contains($jab, 'ambulance') || str_contains($jns, 'sopir')) {
            return 'Supir Ambulance';
        }
        if (str_contains($jab, 'ipal')) {
            return 'Operator IPAL';
        }
        if (str_contains($jab, 'genset')) {
            return 'Operator Genset';
        }
        if (str_contains($jab, 'listrik')) {
            return 'Operator Listrik';
        }
        if (str_contains($jab, 'bangunan') || str_contains($jab, 'sarana dan prasarana')) {
            return 'Operator Bangunan';
        }
        if (str_contains($jab, 'jenazah') || str_contains($jab, 'pemulasaran')) {
            return 'Petugas Pemulasaran Jenazah';
        }
        if (str_contains($jab, 'distibusi obat') || str_contains($jab, 'distribusi obat') || str_contains($jab, 'kurir')) {
            return 'Kurir Obat';
        }
        if (str_contains($jab, 'cssd') || (str_contains($jab, 'operator') && str_contains($ruang, 'cssd'))) {
            return 'Petugas CSSD';
        }
        if (str_contains($jab, 'gudang') || (str_contains($jab, 'operator') && str_contains($ruang, 'gudang'))) {
            return 'Petugas Gudang';
        }
        if (str_contains($jab, 'oksigen') || preg_match('/\bgas\b/i', $jab)) {
            return 'Operator Gas';
        }
        if (str_contains($jab, 'operator air') || (str_contains($jab, 'operator') && str_contains($ruang, 'ipsrs'))) {
            return 'Operator Air';
        }

        // Default: Pelaksana Lainnya
        return 'Pelaksana Lainnya';
    }

    public function getRincianProperty(): Collection
    {
        $matrix = [];
        foreach (self::DEFINISI_TENAGA as $idx => $def) {
            $matrix[$def['jenis']] = [
                'no' => $idx + 1,
                'jenis_tenaga' => $def['jenis'],
                'kelompok_ringkas' => $def['kelompok'],
                'jml_asn' => 0,
                'jml_pppk' => 0,
                'jml_paruh_waktu' => 0,
                'jml_kontrak' => 0,
                'total' => 0,
                'keterangan' => $this->keteranganMap[$def['jenis']] ?? '',
            ];
        }

        $pegawais = Pegawai::where('status_aktif', 'Aktif')->get();
        foreach ($pegawais as $p) {
            $jenis = $this->classifyPegawai($p);
            if (! isset($matrix[$jenis])) {
                $jenis = 'Pelaksana Lainnya';
            }

            match ($p->status_kepegawaian) {
                'PNS' => $matrix[$jenis]['jml_asn']++,
                'PPPK' => $matrix[$jenis]['jml_pppk']++,
                'PPPK Paruh Waktu' => $matrix[$jenis]['jml_paruh_waktu']++,
                'Kontrak' => $matrix[$jenis]['jml_kontrak']++,
                default => $matrix[$jenis]['jml_asn']++,
            };
            $matrix[$jenis]['total']++;
        }

        return collect(array_values($matrix));
    }

    public function getRingkasProperty(): Collection
    {
        $grouped = [];
        foreach (self::KELOMPOK_ORDER as $k) {
            $grouped[$k] = [
                'kelompok' => $k,
                'jml_asn' => 0,
                'jml_pppk' => 0,
                'jml_paruh_waktu' => 0,
                'jml_kontrak' => 0,
                'total' => 0,
                'keterangan' => '',
            ];
        }

        foreach ($this->rincian as $row) {
            $k = $row['kelompok_ringkas'];
            $grouped[$k]['jml_asn'] += $row['jml_asn'];
            $grouped[$k]['jml_pppk'] += $row['jml_pppk'];
            $grouped[$k]['jml_paruh_waktu'] += $row['jml_paruh_waktu'];
            $grouped[$k]['jml_kontrak'] += $row['jml_kontrak'];
            $grouped[$k]['total'] += $row['total'];
            if (trim((string) $row['keterangan']) !== '') {
                $grouped[$k]['keterangan'] = trim($grouped[$k]['keterangan'] . ($grouped[$k]['keterangan'] ? '; ' : '') . $row['keterangan']);
            }
        }

        if ($grouped['Tenaga Teknis Lainnya']['keterangan'] === '') {
            $grouped['Tenaga Teknis Lainnya']['keterangan'] = 'Terdiri dari Petugas Keamanan, Cleaning Service, Operator, Petugas Laundry, Juru Masak, Petugas Pemulasaran Jenazah, Supir Ambulans, Kurir Obat, Petugas Gudang & CSSD';
        }

        return collect(array_values($grouped));
    }

    public function getTotalsProperty(): array
    {
        $rows = $this->rincian;
        $asn = $rows->sum('jml_asn');
        $pppk = $rows->sum('jml_pppk');
        $pw = $rows->sum('jml_paruh_waktu');
        $kontrak = $rows->sum('jml_kontrak');

        return [
            'asn' => $asn,
            'pppk' => $pppk,
            'pw' => $pw,
            'kontrak' => $kontrak,
            'total' => $asn + $pppk + $pw + $kontrak,
        ];
    }
}
