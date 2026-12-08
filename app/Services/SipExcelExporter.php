<?php

namespace App\Services;

use App\Models\SipPegawai;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

class SipExcelExporter
{
    /**
     * Generate a native .xlsx file from a collection of SipPegawai records.
     * Uses pure PHP ZipArchive (no exec / external packages required).
     *
     * @param  Collection<int, SipPegawai>  $records
     * @return string Raw binary contents of the .xlsx file
     */
    public function buildXlsx(Collection $records, string $filterSummary = 'Semua SIP'): string
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'sip_xlsx_');
        if ($tmpPath === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk ekspor Excel.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpPath);
            throw new RuntimeException('Gagal membuka arsip .xlsx.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($records, $filterSummary));
        $zip->close();

        $binary = file_get_contents($tmpPath);
        @unlink($tmpPath);

        if ($binary === false) {
            throw new RuntimeException('Gagal membaca hasil file Excel.');
        }

        return $binary;
    }

    /**
     * @param  Collection<int, SipPegawai>  $records
     */
    private function sheetXml(Collection $records, string $filterSummary): string
    {
        $rows = [];
        $printedAt = now()->format('d/m/Y H:i');

        $rows[] = $this->buildRow(1, [
            ['v' => 'REKAPAN SIP PEGAWAI RSUD KOTA BAUBAU', 's' => 1],
        ]);
        $rows[] = $this->buildRow(2, [
            ['v' => "Filter: {$filterSummary} | Jumlah: {$records->count()} data | Dicetak: {$printedAt}", 's' => 2],
        ]);
        $rows[] = $this->buildRow(3, []);

        $headers = [
            'No',
            'Nama Pegawai',
            'Penempatan',
            'Nomor SIP',
            'Mulai Berlaku',
            'Tanggal Berakhir',
            'Status SIP',
            'Sisa Masa',
            'Dokumen PDF',
            'Keterangan',
        ];
        $rows[] = $this->buildRow(4, array_map(fn (string $h) => ['v' => $h, 's' => 3], $headers));

        $rowNum = 5;
        $index = 1;
        foreach ($records as $sip) {
            $status = $sip->status_sip;
            $statusStyle = match ($status) {
                'Kedaluwarsa' => 5,
                SipPegawai::warningStatusLabel() => 6,
                'Aktif' => 7,
                default => 4,
            };

            $rows[] = $this->buildRow($rowNum, [
                ['v' => $index, 's' => 4, 't' => 'n'],
                ['v' => (string) $sip->nama, 's' => 4],
                ['v' => (string) ($sip->pegawai?->penempatan ?? '-'), 's' => 4],
                ['v' => (string) ($sip->nomor_sip ?? '-'), 's' => 4],
                ['v' => $sip->tanggal_mulai ? $sip->tanggal_mulai->format('d/m/Y') : '-', 's' => 4],
                ['v' => $sip->tanggal_berakhir ? $sip->tanggal_berakhir->format('d/m/Y') : '-', 's' => 4],
                ['v' => $status, 's' => $statusStyle],
                ['v' => $sip->sisa_masa_label, 's' => 4],
                ['v' => $sip->file_pdf ? 'Sudah Upload' : 'Belum', 's' => 4],
                ['v' => (string) ($sip->keterangan ?? '-'), 's' => 4],
            ]);

            $rowNum++;
            $index++;
        }

        $colWidths = [6, 34, 24, 30, 15, 16, 22, 18, 15, 30];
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
  <autoFilter ref="A4:J{$lastRow}"/>
  <mergeCells count="2">
    <mergeCell ref="A1:J1"/>
    <mergeCell ref="A2:J2"/>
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

    private function workbookXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="SIP Pegawai" sheetId="1" r:id="rId1"/>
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
  <fonts count="6">
    <font><sz val="10"/><name val="Calibri"/></font>
    <font><b/><sz val="13"/><name val="Calibri"/></font>
    <font><i/><sz val="10"/><color rgb="FF4B5563"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FF991B1B"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FF92400E"/><name val="Calibri"/></font>
  </fonts>
  <fills count="6">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF1E3A5F"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>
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
  <cellXfs count="8">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment vertical="center"/></xf>
    <xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>
  </cellXfs>
</styleSheet>
XML;
    }
}
