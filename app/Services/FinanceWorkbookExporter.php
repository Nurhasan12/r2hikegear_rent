<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class FinanceWorkbookExporter
{
    public function download(string $kind, array $report, CarbonImmutable $from, CarbonImmutable $to, Collection $notes): StreamedResponse
    {
        $books = $kind === 'books';
        if ($books) {
            $from = CarbonImmutable::parse($report['books']->first()['from']);
            $to = CarbonImmutable::parse($report['books']->last()['to']);
        }
        $filename = ($books ? 'buku-bulanan' : 'rekening-koran').'-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx';
        $title = $books ? 'BUKU BULANAN' : 'REKENING KORAN USAHA';
        $headers = $books
            ? ['Bulan', 'Status', 'Saldo awal (Rp)', 'Pemasukan (Rp)', 'Pengeluaran (Rp)', 'Laba (Rp)', 'Saldo akhir (Rp)', 'Catatan']
            : ['No.', 'Tanggal', 'Referensi', 'Uraian transaksi', 'Masuk (Rp)', 'Keluar (Rp)', 'Saldo (Rp)'];
        $data = [];
        if ($books) {
            foreach ($report['books'] as $book) {
                $data[] = [[$book['label'], 6], [['closed' => 'Selesai', 'open' => 'Berjalan', 'future' => 'Belum dimulai'][$book['state']], 7],
                    [$book['opening'], 10], [$book['income'], 8], [$book['expenses'], 9], [$book['profit'], $book['profit'] < 0 ? 9 : 8],
                    [$book['closing'], 10], [$notes->get($book['month'])?->note ?? '', 6]];
            }
            $opening = $report['books']->first()['opening'];
            $closing = $report['books']->last()['closing'];
            $income = $report['books']->sum('income');
            $expenses = $report['books']->sum('expenses');
            $profit = $report['books']->sum('profit');
            $total = [['TOTAL PERIODE', 11], ['', 11], [$opening, 14], [$income, 12], [$expenses, 13], [$profit, $profit < 0 ? 13 : 12], [$closing, 14], ['', 11]];
        } else {
            foreach ($report['entries'] as $index => $entry) {
                $description = $entry['category'].($entry['description'] !== '' ? ' — '.$entry['description'] : '');
                $data[] = [[$index + 1, 7], [(int) CarbonImmutable::parse('1899-12-30')->diffInDays(CarbonImmutable::parse($entry['date'])), 16], [$entry['reference'], 6],
                    [$description, 6], [$entry['income'] / 100, 8], [$entry['expenses'] / 100, 9], [$entry['balance'] / 100, 10]];
            }
            $opening = $report['opening'];
            $closing = $report['closing'];
            $income = $report['income'];
            $expenses = $report['expenses'];
            $total = [['TOTAL MUTASI / SALDO AKHIR', 11], ['', 11], ['', 11], ['', 11], [$income, 12], [$expenses, 13], [$closing, 14]];
        }
        $lastColumn = $books ? 'H' : 'G';
        $lastDataRow = 7 + count($data);
        $totalRow = $lastDataRow + 1;
        $rows = [
            1 => [['R2HIKEGEAR  /  '.$title, 1]],
            2 => [['Periode '.$from->format('d/m/Y').' – '.$to->format('d/m/Y').'   •   Dicetak '.now('Asia/Jakarta')->format('d/m/Y H:i').' WIB', 2]],
            4 => [['Saldo awal', 3], ['', 0], ['', 0], [$opening, 4], ['Total pemasukan', 3], [$income, 8]],
            5 => [['Saldo akhir', 3], ['', 0], ['', 0], [$closing, 4], ['Total pengeluaran', 3], [$expenses, 9]],
            7 => array_map(fn ($label) => [$label, 5], $headers),
        ];
        foreach ($data as $index => $row) {
            $rows[$index + 8] = $row;
        }
        $rows[$totalRow] = $total;
        $rows[$totalRow + 2] = [[$books ? 'Rekap bulan penuh. Saldo akhir diteruskan sebagai saldo awal bulan berikutnya.' : 'Saldo akhir = saldo awal + total pemasukan − total pengeluaran.', 15]];
        $rows[$totalRow + 3] = [['Sumber: nilai sewa aktif/selesai setelah potongan dan refund, serta catatan kas usaha.', 15]];
        $merges = ['A1:'.$lastColumn.'1', 'A2:'.$lastColumn.'2', 'A4:C4', 'F4:'.$lastColumn.'4', 'A5:C5', 'F5:'.$lastColumn.'5',
            'A'.$totalRow.':'.($books ? 'B' : 'D').$totalRow,
            'A'.($totalRow + 2).':'.$lastColumn.($totalRow + 2), 'A'.($totalRow + 3).':'.$lastColumn.($totalRow + 3)];
        $sheetName = $books ? 'Buku Bulanan' : 'Rekening Koran';
        $widths = $books ? [22, 15, 22, 22, 22, 22, 22, 44] : [6, 15, 23, 52, 22, 22, 23];
        return $this->workbook($filename, $sheetName, $rows, $merges, $widths, $lastDataRow);
    }

    public function productRentals(array $report, CarbonImmutable $from, CarbonImmutable $to, string $category): StreamedResponse
    {
        $rows = [
            1 => [['R2HIKEGEAR  /  LAPORAN PENYEWAAN PRODUK', 1]],
            2 => [['Periode '.$from->format('d/m/Y').' – '.$to->format('d/m/Y').'   •   '.$category, 2]],
            4 => [['Produk disewa', 3], ['', 0], ['', 0], [$report['product_count'], 7], ['Pendapatan bersih (Rp)', 3], ['', 0], ['', 0], [$report['revenue'], 8]],
            5 => [['Transaksi sewa', 3], ['', 0], ['', 0], [$report['rental_count'], 7], ['Jumlah unit disewa', 3], ['', 0], ['', 0], [$report['units'], 7]],
            7 => array_map(fn ($label) => [$label, 5], ['No.', 'Produk', 'Kategori', 'Sewa (kali)', 'Unit disewa', 'Durasi (hari)', 'Unit-hari', 'Pendapatan (Rp)']),
        ];
        foreach ($report['rows'] as $index => $row) {
            $rows[$index + 8] = [[$index + 1, 7], [$row['name'], 6], [$row['category'], 6], [count($row['rentals']), 7],
                [$row['units'], 7], [$row['days'], 7], [$row['unit_days'], 7], [$row['revenue'], 8]];
        }
        $lastDataRow = 7 + $report['rows']->count();
        $total = $lastDataRow + 1;
        $rows[$total] = [['TOTAL', 11], ['', 11], ['', 11], ['', 11], [$report['units'], 11], [$report['days'], 11], [$report['unit_days'], 11], [$report['revenue'], 12]];
        $rows[$total + 2] = [['Sewa aktif/selesai dengan tanggal mulai dalam periode. Sewa lintas bulan dihitung satu kali di bulan mulai.', 15]];
        $rows[$total + 3] = [['Durasi = jumlah hari per transaksi produk. Unit-hari = unit × durasi; contoh 2 unit selama 3 hari = 3 hari dan 6 unit-hari.', 15]];
        $rows[$total + 4] = [['Pendapatan dialokasikan dari nilai sewa bersih setelah diskon, voucher/poin, dan refund, berdasarkan proporsi harga item tersimpan.', 15]];
        $merges = ['A1:H1','A2:H2','A4:C4','E4:G4','A5:C5','E5:G5','A'.$total.':D'.$total];
        foreach ([2,3,4] as $offset) {
            $merges[] = 'A'.($total + $offset).':H'.($total + $offset);
        }

        return $this->workbook('penyewaan-produk-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx', 'Penyewaan Produk', $rows, $merges, [6,36,22,14,15,16,16,24], $lastDataRow);
    }

    private function workbook(string $filename, string $sheetName, array $rows, array $merges, array $widths, int $lastDataRow): StreamedResponse
    {
        $lastColumn = chr(64 + count($widths));
        $lastRow = max(array_keys($rows));
        $sheet = $this->sheet($rows, $merges, $widths, $lastColumn, $lastDataRow);
        return response()->streamDownload(function () use ($sheet, $sheetName, $lastColumn, $lastRow) {
            $path = tempnam(sys_get_temp_dir(), 'r2-finance-');
            if ($path === false) {
                throw new RuntimeException('Tidak dapat menyiapkan ekspor Excel.');
            }
            try {
                $zip = new ZipArchive();
                if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
                    throw new RuntimeException('Tidak dapat membuat file Excel.');
                }
                $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
                $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
                $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><bookViews><workbookView/></bookViews><sheets><sheet name="'.$this->xml($sheetName).'" sheetId="1" r:id="rId1"/></sheets><definedNames><definedName name="_xlnm.Print_Titles" localSheetId="0">\''.$sheetName.'\'!$7:$7</definedName><definedName name="_xlnm.Print_Area" localSheetId="0">\''.$sheetName.'\'!$A$1:$'.$lastColumn.'$'.$lastRow.'</definedName></definedNames></workbook>');
                $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
                $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
                $zip->addFromString('xl/styles.xml', $this->styles());
                if (! $zip->close()) {
                    throw new RuntimeException('Gagal menyelesaikan file Excel.');
                }
                readfile($path);
            } finally {
                if (is_file($path)) {
                    unlink($path);
                }
            }
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Cache-Control' => 'private, no-store']);
    }

    private function xml(string $text): string
    {
        return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function sheet(array $rows, array $merges, array $widths, string $lastColumn, int $lastDataRow): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr><dimension ref="A1:'.$lastColumn.max(array_keys($rows)).'"/><sheetViews><sheetView showGridLines="0" workbookViewId="0"><pane ySplit="7" topLeftCell="A8" activePane="bottomLeft" state="frozen"/><selection pane="bottomLeft" activeCell="A8" sqref="A8"/></sheetView></sheetViews><sheetFormatPr defaultRowHeight="18"/><cols>';
        foreach ($widths as $index => $width) {
            $xml .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';
        foreach ($rows as $number => $cells) {
            $height = $number === 1 ? 32 : ($number === 7 ? 28 : 24);
            if ($number > 7) {
                foreach ($cells as $index => [$value]) {
                    if (is_string($value)) {
                        $cellWidth = $widths[$index] ?? 40;
                        foreach ($merges as $merge) {
                            if (preg_match('/^([A-Z])([0-9]+):([A-Z])([0-9]+)$/D', $merge, $parts)
                                && (int) $parts[2] === $number && (int) $parts[4] === $number
                                && ord($parts[1]) - 65 === $index) {
                                $cellWidth = array_sum(array_slice($widths, $index, ord($parts[3]) - ord($parts[1]) + 1));
                                break;
                            }
                        }
                        $height = max($height, min(130, 15 * (int) ceil(mb_strlen($value) / max(10, $cellWidth - 3))));
                    }
                }
            }
            $xml .= '<row r="'.$number.'" ht="'.$height.'" customHeight="1">';
            foreach ($cells as $index => [$value, $style]) {
                $ref = chr(65 + $index).$number;
                if (is_int($value) || is_float($value)) {
                    $xml .= '<c r="'.$ref.'" s="'.$style.'" t="n"><v>'.number_format($value, 2, '.', '').'</v></c>';
                } else {
                    // Inline strings never become spreadsheet formulas.
                    $xml .= '<c r="'.$ref.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.$this->xml((string) $value).'</t></is></c>';
                }
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData><autoFilter ref="A7:'.$lastColumn.max(7, $lastDataRow).'"/><mergeCells count="'.count($merges).'">';
        foreach ($merges as $merge) {
            $xml .= '<mergeCell ref="'.$merge.'"/>';
        }

        return $xml.'</mergeCells><printOptions horizontalCentered="1"/><pageMargins left="0.25" right="0.25" top="0.35" bottom="0.35" header="0.15" footer="0.15"/><pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/><headerFooter><oddFooter>&amp;LR2HIKEGEAR&amp;RHalaman &amp;P / &amp;N</oddFooter></headerFooter></worksheet>';
    }

    private function styles(): string
    {
        $font = fn ($size, $color, $bold = false) => '<font>'.($bold ? '<b/>' : '').'<sz val="'.$size.'"/><color rgb="FF'.$color.'"/><name val="Calibri"/></font>';
        $fonts = $font(10, '334155').$font(16, '30281F', true).$font(9, '64748B').$font(9, '64748B', true).$font(11, '30281F', true).$font(9, 'FFFFFF', true).$font(10, '16803D').$font(10, 'DC2626').$font(10, '334155', true);
        $xf = fn ($font, $fill = 0, $border = 0, $number = 0, $align = 'left', $wrap = false) => '<xf numFmtId="'.$number.'" fontId="'.$font.'" fillId="'.$fill.'" borderId="'.$border.'" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="'.$align.'" vertical="center"'.($wrap ? ' wrapText="1"' : '').'/></xf>';
        $formats = $xf(0).$xf(1).$xf(2).$xf(3).$xf(4, 0, 0, 164, 'right').$xf(5, 2, 0, 0, 'left', true)
            .$xf(0, 0, 1, 0, 'left', true).$xf(0, 0, 1, 0, 'center').$xf(6, 0, 1, 164, 'right').$xf(7, 0, 1, 164, 'right')
            .$xf(0, 0, 1, 164, 'right').$xf(8, 3, 1, 0, 'left', true).$xf(6, 3, 1, 164, 'right').$xf(7, 3, 1, 164, 'right').$xf(8, 3, 1, 164, 'right').$xf(2, 0, 0, 0, 'left', true).$xf(0, 0, 1, 165, 'center');

        return '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="2"><numFmt numFmtId="164" formatCode="#,##0.00;[Red](#,##0.00);&quot;-&quot;"/><numFmt numFmtId="165" formatCode="dd/mm/yyyy"/></numFmts><fonts count="9">'.$fonts.'</fonts><fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF563E1D"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF7F1E8"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left/><right/><top/><bottom style="hair"><color rgb="FFE2E8F0"/></bottom><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="17">'.$formats.'</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }
}
