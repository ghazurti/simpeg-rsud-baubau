<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\SipPegawai;
use Carbon\Carbon;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class SipExcelImporter
{
    private const BULAN_ID = [
        'januari' => 1, 'jan' => 1,
        'februari' => 2, 'pebruari' => 2, 'feb' => 2,
        'maret' => 3, 'mar' => 3,
        'april' => 4, 'apr' => 4,
        'mei' => 5, 'may' => 5,
        'juni' => 6, 'jun' => 6,
        'juli' => 7, 'julii' => 7, 'jul' => 7,
        'agustus' => 8, 'ags' => 8, 'agt' => 8, 'aug' => 8,
        'september' => 9, 'sep' => 9, 'sept' => 9,
        'oktober' => 10, 'okt' => 10, 'oct' => 10,
        'november' => 11, 'nopember' => 11, 'movember' => 11, 'nov' => 11, 'nop' => 11,
        'desember' => 12, 'des' => 12, 'dec' => 12,
    ];

    /**
     * @return array{imported:int, updated:int, matched_pegawai:int, skipped:int, unparsed_dates:int}
     */
    public function import(string $filePath, bool $replaceExisting = false): array
    {
        if (! is_file($filePath)) {
            throw new RuntimeException("File Excel tidak ditemukan: {$filePath}");
        }

        $rows = $this->readXlsxRows($filePath);
        if (empty($rows)) {
            throw new RuntimeException('File Excel kosong atau tidak memiliki data pada sheet pertama.');
        }

        $headerIndex = $this->detectHeaderRow($rows);
        $pegawaiMap = $this->buildPegawaiLookup();

        if ($replaceExisting) {
            SipPegawai::query()->delete();
        }

        $imported = 0;
        $updated = 0;
        $matchedPegawai = 0;
        $skipped = 0;
        $unparsedDates = 0;
        $seq = 0;

        foreach (array_slice($rows, $headerIndex + 1) as $row) {
            $nama = trim((string) ($row[1] ?? ''));
            $nomorSip = trim((string) ($row[2] ?? ''));
            $mulaiRaw = trim((string) ($row[3] ?? ''));
            $berakhirRaw = trim((string) ($row[4] ?? ''));
            $ket = trim((string) ($row[5] ?? ''));

            if ($nama === '') {
                $skipped++;
                continue;
            }

            $seq++;
            $noUrut = is_numeric($row[0] ?? null) ? (int) $row[0] : $seq;

            $tglMulai = $this->parseDate($mulaiRaw);
            $tglBerakhir = $this->parseDate($berakhirRaw);

            if ($mulaiRaw !== '' && ! $tglMulai) {
                $unparsedDates++;
            }
            if ($berakhirRaw !== '' && ! $tglBerakhir) {
                $unparsedDates++;
            }

            $pegawaiId = $this->matchPegawaiId($nama, $pegawaiMap);
            if ($pegawaiId !== null) {
                $matchedPegawai++;
            }

            $attributes = [
                'no_urut' => $noUrut,
                'pegawai_id' => $pegawaiId,
                'nama' => $nama,
                'nomor_sip' => $nomorSip !== '' ? $nomorSip : null,
                'tanggal_mulai' => $tglMulai?->toDateString(),
                'tanggal_mulai_raw' => $mulaiRaw !== '' ? mb_substr($mulaiRaw, 0, 60) : null,
                'tanggal_berakhir' => $tglBerakhir?->toDateString(),
                'tanggal_berakhir_raw' => $berakhirRaw !== '' ? mb_substr($berakhirRaw, 0, 60) : null,
                'keterangan' => $ket !== '' ? mb_substr($ket, 0, 255) : null,
            ];

            $existing = $nomorSip !== ''
                ? SipPegawai::where('nama', $nama)->where('nomor_sip', $nomorSip)->first()
                : SipPegawai::where('nama', $nama)->whereNull('nomor_sip')->first();

            if ($existing) {
                $existing->update($attributes);
                $updated++;
            } else {
                SipPegawai::create($attributes);
                $imported++;
            }
        }

        return [
            'imported' => $imported,
            'updated' => $updated,
            'matched_pegawai' => $matchedPegawai,
            'skipped' => $skipped,
            'unparsed_dates' => $unparsedDates,
        ];
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function readXlsxRows(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('Gagal membuka file .xlsx (pastikan format Excel valid).');
        }

        try {
            $sharedStrings = [];
            $ssXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXml !== false) {
                $ss = new SimpleXMLElement($ssXml);
                foreach ($ss->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }

            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXml === false) {
                throw new RuntimeException('Worksheet pertama (sheet1.xml) tidak ditemukan.');
            }

            $sheet = new SimpleXMLElement($sheetXml);
            $rows = [];

            foreach ($sheet->sheetData->row as $rowNode) {
                $rowData = [];
                foreach ($rowNode->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
                    $colIdx = $this->colToIndex($colLetters);
                    $type = (string) $cell['t'];

                    if ($type === 's') {
                        $idx = (int) $cell->v;
                        $val = $sharedStrings[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $val = (string) $cell->is->t;
                    } else {
                        $val = (string) $cell->v;
                    }

                    $rowData[$colIdx] = $val;
                }
                if (! empty($rowData)) {
                    $maxCol = max(array_keys($rowData));
                    $normalized = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $normalized[$c] = $rowData[$c] ?? '';
                    }
                    $rows[] = $normalized;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    private function colToIndex(string $letters): int
    {
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return max(0, $index - 1);
    }

    /**
     * @param array<int, array<int, string>> $rows
     */
    private function detectHeaderRow(array $rows): int
    {
        foreach ($rows as $idx => $row) {
            $joined = strtolower(implode(' ', $row));
            if (str_contains($joined, 'nama') && str_contains($joined, 'sip')) {
                return $idx;
            }
        }

        return 0;
    }

    private function parseDate(string $raw): ?Carbon
    {
        $val = trim(ltrim(trim($raw), "'`"));
        if ($val === '' || $val === '-' || strtolower($val) === 'seumur hidup') {
            return null;
        }

        // Bila berisi rentang seperti "22 September 2022 S.D 27 Februari 2027", ambil tanggal pertama
        if (preg_match('/^(.+?)\s+s\.?\s*d\.?\s+/i', $val, $m)) {
            $val = trim($m[1]);
        }

        // Excel serial date number (mis. 45080)
        if (is_numeric($val)) {
            $num = (float) $val;
            if ($num >= 20000 && $num <= 70000) {
                return Carbon::create(1899, 12, 30)->addDays((int) floor($num));
            }
        }

        // Format DD/MM/YYYY atau DD - MM - YYYY atau DD.MM.YYYY
        if (preg_match('/^(\d{1,2})\s*[\/\-\.]\s*(\d{1,2})\s*[\/\-\.]\s*(\d{2,4})$/', $val, $m)) {
            $d = (int) $m[1];
            $mo = (int) $m[2];
            $y = (int) $m[3];
            if ($y < 100) {
                $y += ($y >= 50 ? 1900 : 2000);
            }
            if ($mo > 12 && $d <= 12) {
                [$d, $mo] = [$mo, $d];
            }
            if (checkdate($mo, $d, $y)) {
                return Carbon::createFromDate($y, $mo, $d);
            }
        }

        // Format YYYY-MM-DD
        if (preg_match('/^(\d{4})\s*[\/\-]\s*(\d{1,2})\s*[\/\-]\s*(\d{1,2})/', $val, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return Carbon::createFromDate($y, $mo, $d);
            }
        }

        // Format teks Indonesia (termasuk tanpa spasi mis. "3Juni 2030", "13 April2029")
        $cleaned = preg_replace('/\s+/', ' ', strtolower($val));
        if (preg_match('/^(\d{1,2})\s*([a-z]+)\s*(\d{2,4})$/i', $cleaned, $m)) {
            $d = (int) $m[1];
            $bulanNama = strtolower($m[2]);
            $y = (int) $m[3];
            if ($y < 100) {
                $y += 2000;
            }
            $mo = self::BULAN_ID[$bulanNama] ?? null;
            if ($mo && checkdate($mo, $d, $y)) {
                return Carbon::createFromDate($y, $mo, $d);
            }
        }

        return null;
    }

    /**
     * @return array<string, int>
     */
    private function buildPegawaiLookup(): array
    {
        $map = [];
        foreach (Pegawai::select('id', 'nama')->get() as $p) {
            $key = $this->normalizeName($p->nama);
            if ($key !== '' && ! isset($map[$key])) {
                $map[$key] = $p->id;
            }
        }

        return $map;
    }

    /**
     * @param array<string, int> $map
     */
    private function matchPegawaiId(string $nama, array $map): ?int
    {
        $key = $this->normalizeName($nama);
        if ($key === '') {
            return null;
        }

        return $map[$key] ?? null;
    }

    private function normalizeName(string $nama): string
    {
        $s = strtolower($nama);
        // Ambil bagian sebelum koma pertama (hilangkan gelar belakang seperti ", Sp.PD", ", S.Kep")
        $parts = explode(',', $s);
        $core = $parts[0];
        // Hilangkan gelar depan umum
        $core = preg_replace('/\b(drg|dr|ns|apt|hj|h|ir|drs|dra|prof)\b\.?/i', ' ', $core);
        $core = preg_replace('/[^a-z\s]/', ' ', $core);
        $core = trim(preg_replace('/\s+/', ' ', $core));

        return $core;
    }
}
