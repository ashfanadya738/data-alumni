<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AlumniTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        // Data contoh untuk template
        return [
            [
                '1234567890',
                'Ahmad Wijaya',
                'Laki-laki',
                'Islam',
                'Jakarta',
                '2000-01-15',
                'Jl. Merdeka No. 123, Jakarta Selatan',
                '081234567890',
                'ahmad.wijaya@email.com',
                '2020',
                '2024',
                'Kuliah',
                '', // nama_sekolah_lanjut (kosong karena Kuliah)
                'Universitas Indonesia',
                'Teknik Informatika',
                '', // nama_perusahaan
                '', // posisi_kerja
                '', // jenis_usaha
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
            'tanggal_lahir',
            'alamat_domisili',
            'no_telp',
            'email',
            'angkatan',
            'tahun_lulus',
            'jenjang_selanjutnya',
            'nama_sekolah_lanjut',
            'nama_universitas',
            'jurusan',
            'nama_perusahaan',
            'posisi_kerja',
            'jenis_usaha',
        ];
    }

    public function title(): string
    {
        return 'Template Import Alumni';
    }

    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4A3020'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Set border untuk semua data
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => 'D4B896'],
                ],
            ],
        ]);

        // Set warna background untuk baris contoh
        for ($i = 2; $i <= 4; $i++) {
            $sheet->getStyle("A{$i}:R{$i}")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FAF6F0'],
                ],
            ]);
        }

        // Tambahkan keterangan di sheet
        $sheet->getComment('A1')->getText()->createTextRun("NISN (10 digit unik)");
        $sheet->getComment('B1')->getText()->createTextRun("Nama lengkap sesuai ijazah");
        $sheet->getComment('C1')->getText()->createTextRun("Isi: Laki-laki atau Perempuan");
        $sheet->getComment('D1')->getText()->createTextRun("Isi: Islam, Kristen, Katolik, Hindu, Buddha, Konghucu");
        $sheet->getComment('L1')->getText()->createTextRun("Pilih salah satu:\n- SMK/MA/SMA\n- Kuliah\n- Kerja\n- Wirausaha");
        
        // Catatan penting
        $sheet->setCellValue('T1', '📋 PETUNJUK PENGISIAN:');
        $sheet->setCellValue('T2', '1. Jangan mengubah nama kolom (baris pertama)');
        $sheet->setCellValue('T3', '2. Kolom wajib diisi: semua kecuali field jenjang yang tidak relevan');
        $sheet->setCellValue('T4', '3. Jika jenjang_selanjutnya = SMK/MA/SMA, isi nama_sekolah_lanjut');
        $sheet->setCellValue('T5', '4. Jika jenjang_selanjutnya = Kuliah, isi nama_universitas & jurusan');
        $sheet->setCellValue('T6', '5. Jika jenjang_selanjutnya = Kerja, isi nama_perusahaan & posisi_kerja');
        $sheet->setCellValue('T7', '6. Jika jenjang_selanjutnya = Wirausaha, isi jenis_usaha');
        $sheet->setCellValue('T8', '7. Format tanggal: YYYY-MM-DD (contoh: 2000-01-15)');
        $sheet->setCellValue('T9', '8. Email harus unik dan valid');
        
        $sheet->getStyle('T1:T9')->getFont()->setSize(9);
        $sheet->getStyle('T1')->getFont()->setBold(true);
        
        return $sheet;
    }
}