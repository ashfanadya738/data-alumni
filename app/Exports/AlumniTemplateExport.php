<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AlumniTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    public function array(): array
    {
        return [
            [
                '1234567890',
                'Ahmad Wijaya',
                'Laki-laki',
                'Islam',
                'Jakarta',
                '2000-01-15',   // tanggal_lahir — format YYYY-MM-DD
                'Jl. Merdeka No. 123, Jakarta Selatan',
                '081234567890',
                'ahmad.wijaya@email.com',
                '2020',
                '2024',
                'Kuliah',
                '',                     // nama_sekolah_lanjut
                'Universitas Indonesia', // nama_universitas
                'Teknik Informatika',    // jurusan
                '',                     // nama_perusahaan
                '',                     // posisi_kerja
                '',                     // jenis_usaha
            ],
            [
                '0987654321',
                'Siti Rahmawati',
                'Perempuan',
                'Islam',
                'Bandung',
                '2000-05-20',
                'Jl. Asia Afrika No. 45, Bandung',
                '082345678901',
                'siti.rahmawati@email.com',
                '2020',
                '2024',
                'Kerja',
                '',
                '',
                '',
                'PT Tech Solution',
                'Software Developer',
                '',
            ],
            [
                '1122334455',
                'Budi Santoso',
                'Laki-laki',
                'Kristen',
                'Surabaya',
                '2000-08-10',
                'Jl. Raya Darmo No. 78, Surabaya',
                '083456789012',
                'budi.santoso@email.com',
                '2019',
                '2023',
                'Wirausaha',
                '',
                '',
                '',
                '',
                '',
                'Bisnis Kuliner',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'nisn',
            'nama_lengkap',
            'jenis_kelamin',
            'agama',
            'tempat_lahir',
            'tanggal_lahir',        // format: YYYY-MM-DD
            'alamat_domisili',
            'no_telp',
            'email',
            'angkatan',
            'tahun_lulus',
            'jenjang_selanjutnya',  // SMK/MA/SMA | Kuliah | Kerja | Wirausaha
            'nama_sekolah_lanjut',  // isi jika jenjang_selanjutnya = SMK/MA/SMA
            'nama_universitas',     // isi jika jenjang_selanjutnya = Kuliah
            'jurusan',              // isi jika jenjang_selanjutnya = Kuliah
            'nama_perusahaan',      // isi jika jenjang_selanjutnya = Kerja
            'posisi_kerja',         // isi jika jenjang_selanjutnya = Kerja
            'jenis_usaha',          // isi jika jenjang_selanjutnya = Wirausaha
        ];
    }

    // Paksa kolom tanggal & NISN sebagai teks supaya tidak dikonversi Excel
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT, // nisn
            'F' => NumberFormat::FORMAT_TEXT, // tanggal_lahir
            'H' => NumberFormat::FORMAT_TEXT, // no_telp
            'J' => NumberFormat::FORMAT_TEXT, // angkatan
            'K' => NumberFormat::FORMAT_TEXT, // tahun_lulus
        ];
    }

    public function title(): string
    {
        return 'Template Import Alumni';
    }

    public function styles(Worksheet $sheet)
    {
        // Style header
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4A3020'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Border semua data
        $highestRow    = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => 'D4B896'],
                ],
            ],
        ]);

        // Komentar/tooltip di header
        $sheet->getComment('A1')->getText()->createTextRun("NISN 10 digit, harus unik");
        $sheet->getComment('C1')->getText()->createTextRun("Isi: Laki-laki atau Perempuan");
        $sheet->getComment('D1')->getText()->createTextRun("Isi: Islam, Kristen, Katolik, Hindu, Buddha, Konghucu");
        $sheet->getComment('F1')->getText()->createTextRun("Format: YYYY-MM-DD\nContoh: 2000-01-15");
        $sheet->getComment('L1')->getText()->createTextRun("Pilih salah satu:\n- SMK/MA/SMA\n- Kuliah\n- Kerja\n- Wirausaha");

        return $sheet;
    }
}