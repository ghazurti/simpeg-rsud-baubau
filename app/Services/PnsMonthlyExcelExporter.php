<?php

namespace App\Services;

use App\Models\Pegawai;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

class PnsMonthlyExcelExporter
{
    public const BULAN_LABELS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * @param  Collection<int, Pegawai>  $records
     */
    public function buildXlsx(Collection $records, int $tahun, int $bulan, string $kategoriLabel = 'Semua PNS Aktif'): string
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'pns_xlsx_');
        if ($tmpPath === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk ekspor Excel PNS.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpPath);
            throw new RuntimeException('Gagal membuka arsip .xlsx.');
        }

        $bulanNama = self::BULAN_LABELS[$bulan] ?? (string) $bulan;

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml("PNS {$bulanNama} {$tahun}"));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($records, $tahun, $bulanNama, $kategoriLabel));
        $zip->close();

        $binary = file_get_contents($tmpPath);
        @unlink($tmpPath);

        if ($binary === false) {
            throw new RuntimeException('Gagal membaca hasil file Excel PNS.');
        }

        return $binary;
    }

    /**
     * @param  Collection<int, Pegawai>  $records
     */
    private function sheetXml(Collection $records, int $tahun, string $bulanNama, string $kategoriLabel): string
    {
        $rows = [];
        $printedAt = now()->format('d/m/Y H:i');

        $rows[] = $this->buildRow(1, [
            ['v' => "DAFTAR PEGAWAI PNS BLUD RSUD KOTA BAUBAU - PERIODE " . strtoupper($bulanNama) . " {$tahun}", 's' => 1],
        ]);
        $rows[] = $this->buildRow(2, [
            ['v' => "Kategori: {$kategoriLabel} | Total: {$records->count()} Pegawai | Dicetak: {$printedAt}", 's' => 2],
        ]);
        $rows[] = $this->buildRow(3, []);

        $headers = [
            'No',
            'NIP Baru',
            'Nama Lengkap',
            'L/P',
            'Gol/Ruang',
            'Pangkat',
            'TMT Golongan',
            'Jabatan',
            'Jenis Jabatan',
            'Masa Kerja',
            'Pendidikan',
            'Penempatan / Unit',
            'Tgl Masuk RS',
            'No. HP',
        ];
        $rows[] = $this->buildRow(4, array_map(fn (string $h) => ['v' => $h, 's' => 3], $headers));

        $rowNum = 5;
        $index = 1;
        foreach ($records as $p) {
            $tmtGol = $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-');
            $pend = trim(($p->pendidikan_tk ?: '') . ($p->pendidikan_nama ? ' - ' . $p->pendidikan_nama : ''));
            $tglMasuk = $p->tanggal_masuk_rs ? $p->tanggal_masuk_rs->format('d/m/Y') : 'Data Awal';

            $rows[] = $this->buildRow($rowNum, [
                ['v' => $index, 's' => 4, 't' => 'n'],
                ['v' => (string) ($p->nip_baru ?: '-'), 's' => 4],
                ['v' => (string) $p->nama, 's' => 4],
                ['v' => (string) ($p->jenis_kelamin ?: '-'), 's' => 4],
                ['v' => (string) ($p->gol_ruang ?: '-'), 's' => 4],
                ['v' => (string) ($p->pangkat ?: '-'), 's' => 4],
                ['v' => (string) $tmtGol, 's' => 4],
                ['v' => (string) ($p->jabatan_nama ?: '-'), 's' => 4],
                ['v' => (string) ($p->jabatan_jenis ?: 'Non Fungsional'), 's' => 4],
                ['v' => "{$p->mk_tahun} Thn {$p->mk_bulan} Bln", 's' => 4],
                ['v' => $pend ?: '-', 's' => 4],
                ['v' => (string) ($p->penempatan ?: '-'), 's' => 4],
                ['v' => $tglMasuk, 's' => 4],
                ['v' => (string) ($p->no_telp ?: '-'), 's' => 4],
            ]);

            $rowNum++;
            $index++;
        }

        $colWidths = [6, 22, 32, 6, 11, 22, 14, 28, 16, 15, 26, 24, 14, 16];
        $colsXml = '<cols>';
        foreach ($colWidths as $i => $width) {
            $colIdx = $i + 1;
            $colsXml .= "<col min=\"{$colIdx}\" max=\"{$colIdx}\" width=\"{$width}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $lastRow = max(4, $rowNum - 1);
        $sheetData = implode("\n", $rows);

        return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <sheetViews>
    <sheetView workbookViewId="0">
      <pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/>
    </sheetView>
  </sheetViews>
  {$colsXml}
  <sheetData>
{$sheetData}
  </sheetData>
  <autoFilter ref="A4:N{$lastRow}"/>
  <mergeCells count="2">
    <mergeCell ref="A1:N1"/>
    <mergeCell ref="A2:N2"/>
  </mergeCells>
</worksheet>
XML;
    }

    /**
     * @param  array<int, array{v: int|string, s: int, t?: string}>  $cells
     */
    private function buildRow(int $rowNum, array $cells): string
    {
        if ($cells === []) {
            return "<row r=\"{$rowNum}\"/>";
        }

        $out = "<row r=\"{$rowNum}\">";
        foreach ($cells as $i => $cell) {
            $col = $this->colLetter($i);
            $ref = $col . $rowNum;
            $style = $cell['s'];
            $type = $cell['t'] ?? 'inlineStr';

            if ($type === 'n') {
                $val = (string) $cell['v'];
                $out .= "<c r=\"{$ref}\" s=\"{$style}\"><v>{$val}</v></c>";
            } else {
                $escaped = $this->xmlEscape((string) $cell['v']);
                $out .= "<c r=\"{$ref}\" s=\"{$style}\" t=\"inlineStr\"><is><t>{$escaped}</t></is></c>";
            }
        }
        $out .= '</row>';

        return $out;
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        $index++;
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    private function xmlEscape(string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function contentTypesXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>
XML;
    }

    private function rootRelsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;
    }

    private function workbookXml(string $sheetName): string
    {
        $safe = substr(preg_replace('/[\\\\\/?\*\[\]:]/', '', $sheetName) ?? 'Data PNS', 0, 31);
        $escaped = $this->xmlEscape($safe);

        return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="{$escaped}" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>
XML;
    }

    private function workbookRelsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;
    }

    private function stylesXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="4">
    <font><sz val="10"/><name val="Calibri"/></font>
    <font><b/><sz val="12"/><name val="Calibri"/></font>
    <font><i/><sz val="10"/><color rgb="FF4B5563"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="3">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF14532D"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFD1D5DB"/></left>
      <right style="thin"><color rgb="FFD1D5DB"/></right>
      <top style="thin"><color rgb="FFD1D5DB"/></top>
      <bottom style="thin"><color rgb="FFD1D5DB"/></bottom>
      <diagonal/>
    </border>
  </borders>
  <cellStyleXfs count="1">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
  </cellStyleXfs>
  <cellXfs count="5">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment vertical="center"/></xf>
  </cellXfs>
</styleSheet>
XML;
    }
}
