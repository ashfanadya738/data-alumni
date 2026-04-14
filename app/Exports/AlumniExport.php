<?php

// ════════════════════════════════════════════════════════
//  File: app/Exports/AlumniExport.php (DIPERBAIKI)
// ════════════════════════════════════════════════════════

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Illuminate\Support\Collection;

class AlumniExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected Collection $alumni;
    protected string $namaSekolah;
    protected string $dicetak;
    protected string $oleh;

    // Warna yang lebih soft untuk cetak
    const GREEN_DARK  = '2B4A3A';
    const GREEN_MID   = '5A8A70';
    const GREEN_LIGHT = 'E8F0EC';
    const CREAM       = 'FAF8F4';
    const CREAM_DARK  = 'F0ECE4';
    const BORDER_CLR  = 'C0C0C0';  // lebih soft
    const INK         = '1A1410';
    const INK_MID     = '5C4A38';
    const INK_SOFT    = '808080';
    const BLUE_SOFT   = 'E8EFF8';
    const BLUE_TEXT   = '1E4080';
    const PINK_SOFT   = 'F8EAF0';
    const PINK_TEXT   = '8A2060';
    const WHITE       = 'FFFFFF';

    public function __construct(Collection $alumni, string $namaSekolah, string $dicetak, string $oleh)
    {
        $this->alumni      = $alumni;
        $this->namaSekolah = $namaSekolah;
        $this->dicetak     = $dicetak;
        $this->oleh        = $oleh;
    }

    public function collection(): Collection
    {
        return $this->alumni->map(fn ($a, $i) => [
            'no'          => $i + 1,
            'nisn'        => $this->formatNisn($a->nisn ?? ''),
            'nama'        => $a->nama_lengkap ?? '',
            'kelamin'     => $this->formatGender($a->jenis_kelamin ?? ''),
            'angkatan'    => $a->angkatan ?? '',
            'tahun_lulus' => $a->tahun_lulus ?? '',
            'no_telp'     => $this->formatPhone($a->no_telp ?? ''),
            'email'       => $a->email ?? '',
            'jenjang'     => $a->jenjang_selanjutnya ?? '—',
        ]);
    }

    private function formatNisn($nisn): string
    {
        // Format NISN jadi teks agar tidak berubah jadi scientific notation
        return (string) $nisn;
    }

    private function formatPhone($phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $phone);
        if (strlen($phone) > 12) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }
        return $phone ?: '—';
    }

    private function formatGender($gender): string
    {
        if (strtolower($gender) === 'laki-laki' || $gender === 'L') return 'L';
        if (strtolower($gender) === 'perempuan' || $gender === 'P') return 'P';
        return $gender === 'L' ? 'L' : 'P';
    }

    public function headings(): array
    {
        return [
            ['NO', 'NISN', 'NAMA LENGKAP', 'JK', 'ANGKATAN', 'THN LULUS', 'NO. TELPON', 'EMAIL', 'JENJANG']
        ];
    }

    public function title(): string
    {
        return 'Data Alumni';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 16,  // NISN
            'C' => 28,  // Nama
            'D' => 5,   // JK
            'E' => 10,  // Angkatan
            'F' => 10,  // Tahun Lulus
            'G' => 15,  // No Telp
            'H' => 30,  // Email
            'I' => 18,  // Jenjang
        ];
    }

    public function styles($sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // HAPUS ROW KOSONG DI AWAL (tidak perlu insert 10 baris)
                // Data dimulai dari baris 1

                // ══ BARIS 1: JUDUL ══
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'REKAP DATA ALUMNI');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 18, 'name' => 'Arial', 'color' => ['rgb' => self::WHITE]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::GREEN_DARK]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(32);

                // ══ BARIS 2: SUB JUDUL ══
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'Sistem Informasi Alumni (SiAlum)');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => self::WHITE]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::GREEN_MID]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(20);

                // ══ BARIS 3: INFO SEKOLAH ══
                $sheet->mergeCells('A3:B3');
                $sheet->setCellValue('A3', 'Sekolah');
                $sheet->mergeCells('C3:I3');
                $sheet->setCellValue('C3', $this->namaSekolah);
                $this->styleInfoRow($sheet, 3);

                // ══ BARIS 4: TANGGAL CETAK ══
                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', 'Dicetak');
                $sheet->mergeCells('C4:I4');
                $sheet->setCellValue('C4', $this->dicetak);
                $this->styleInfoRow($sheet, 4);

                // ══ BARIS 5: DICETAK OLEH ══
                $sheet->mergeCells('A5:B5');
                $sheet->setCellValue('A5', 'Oleh');
                $sheet->mergeCells('C5:I5');
                $sheet->setCellValue('C5', $this->oleh);
                $this->styleInfoRow($sheet, 5);

                // ══ BARIS 6: STATISTIK SINGKAT ══
                $laki = $this->alumni->filter(fn($a) => $this->formatGender($a->jenis_kelamin ?? '') === 'L')->count();
                $perempuan = $this->alumni->filter(fn($a) => $this->formatGender($a->jenis_kelamin ?? '') === 'P')->count();
                $angkatanUnik = $this->alumni->pluck('angkatan')->unique()->count();
                
                $sheet->setCellValue('A6', 'Total: ' . $this->alumni->count());
                $sheet->setCellValue('B6', 'L: ' . $laki);
                $sheet->setCellValue('C6', 'P: ' . $perempuan);
                $sheet->setCellValue('D6', 'Angkatan: ' . $angkatanUnik);
                $sheet->mergeCells('E6:I6');
                
                $sheet->getStyle('A6:I6')->applyFromArray([
                    'font' => ['size' => 9, 'color' => ['rgb' => self::INK_MID]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::CREAM_DARK]],
                ]);
                $sheet->getRowDimension(6)->setRowHeight(18);

                // ══ SPACER ══
                $sheet->getRowDimension(7)->setRowHeight(6);

                // ══ BARIS 8: HEADER TABEL ══
                $headerRow = 8;
                $sheet->setCellValue('A' . $headerRow, 'NO');
                $sheet->setCellValue('B' . $headerRow, 'NISN');
                $sheet->setCellValue('C' . $headerRow, 'NAMA LENGKAP');
                $sheet->setCellValue('D' . $headerRow, 'JK');
                $sheet->setCellValue('E' . $headerRow, 'ANGKATAN');
                $sheet->setCellValue('F' . $headerRow, 'THN LULUS');
                $sheet->setCellValue('G' . $headerRow, 'NO. TELPON');
                $sheet->setCellValue('H' . $headerRow, 'EMAIL');
                $sheet->setCellValue('I' . $headerRow, 'JENJANG');

                $sheet->getStyle('A' . $headerRow . ':I' . $headerRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => self::WHITE]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::GREEN_DARK]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]]],
                ]);
                $sheet->getRowDimension($headerRow)->setRowHeight(24);

                // ══ BARIS 9+: DATA ALUMNI ══
                $startDataRow = 9;
                $row = $startDataRow;
                
                foreach ($this->alumni as $index => $alumnus) {
                    $isEven = ($row % 2 == 0);
                    $rowFill = $isEven ? self::CREAM : self::WHITE;
                    
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValueExplicit('B' . $row, $this->formatNisn($alumnus->nisn ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValue('C' . $row, $alumnus->nama_lengkap ?? '');
                    $sheet->setCellValue('D' . $row, $this->formatGender($alumnus->jenis_kelamin ?? ''));
                    $sheet->setCellValue('E' . $row, $alumnus->angkatan ?? '');
                    $sheet->setCellValue('F' . $row, $alumnus->tahun_lulus ?? '');
                    $sheet->setCellValue('G' . $row, $this->formatPhone($alumnus->no_telp ?? ''));
                    $sheet->setCellValue('H' . $row, $alumnus->email ?? '');
                    $sheet->setCellValue('I' . $row, $alumnus->jenjang_selanjutnya ?? '—');
                    
                    // Style baris data
                    $sheet->getStyle('A' . $row . ':I' . $row)->applyFromArray([
                        'font' => ['size' => 9, 'color' => ['rgb' => self::INK]],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $rowFill]],
                        'borders' => [
                            'bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]],
                            'left' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]],
                            'right' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]],
                        ],
                    ]);
                    
                    // Alignment khusus
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Nama bold
                    $sheet->getStyle('C' . $row)->getFont()->setBold(true);
                    
                    // Email format
                    $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    
                    $sheet->getRowDimension($row)->setRowHeight(18);
                    $row++;
                }
                
                // ══ BORDER LUAR UNTUK TABEL ══
                $lastRow = $row - 1;
                if ($lastRow >= $startDataRow) {
                    $sheet->getStyle('A' . $headerRow . ':I' . $lastRow)->applyFromArray([
                        'borders' => [
                            'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => self::GREEN_DARK]],
                        ],
                    ]);
                }
                
                // ══ FREEZE PANE (header tetap terlihat) ══
                $sheet->freezePane('A' . ($headerRow + 1));
                
                // ══ PRINT SETTINGS UNTUK CETAK RAPI ══
                $sheet->getPageSetup()
                    ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                    ->setFitToPage(true)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0)
                    ->setPaperSize(PageSetup::PAPERSIZE_A4);
                
                // Header berulang di setiap halaman cetak
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);
                
                // Margin untuk cetak
                $sheet->getPageMargins()
                    ->setTop(0.75)
                    ->setBottom(0.75)
                    ->setLeft(0.5)
                    ->setRight(0.5);
                
                // Print area
                $sheet->getPageSetup()->setPrintArea('A1:I' . $lastRow);
                
                // Gridlines nonaktif saat cetak
                $sheet->setShowGridlines(false);
                $sheet->setPrintGridlines(false);
            },
        ];
    }
    
    private function styleInfoRow($sheet, $row): void
    {
        $sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => self::INK_MID]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::CREAM_DARK]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]]],
        ]);
        
        $sheet->getStyle('C' . $row . ':I' . $row)->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => self::INK]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::CREAM]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER_CLR]]],
        ]);
        
        $sheet->getRowDimension($row)->setRowHeight(18);
    }
}