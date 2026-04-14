<?php

namespace App\Imports;

use App\Models\Alumni;
use App\Models\Pengguna;
use App\Models\Sekolah;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AlumniImport implements ToModel, WithHeadingRow, WithValidation, WithMapping
{
    private $importedCount = 0;
    private $skippedCount  = 0;

    // Cast semua kolom rawan jadi string sebelum validasi & model
    public function map($row): array
    {
        return [
            'nisn'                => (string) ($row['nisn'] ?? ''),
            'nama_lengkap'        => $row['nama_lengkap']        ?? '',
            'jenis_kelamin'       => $row['jenis_kelamin']       ?? '',
            'agama'               => $row['agama']               ?? '',
            'tempat_lahir'        => $row['tempat_lahir']        ?? '',
            'tanggal_lahir'       => $row['tanggal_lahir']       ?? '',
            'alamat_domisili'     => $row['alamat_domisili']     ?? '',
            'no_telp'             => (string) ($row['no_telp']   ?? ''),
            'email'               => $row['email']               ?? '',
            'angkatan'            => (string) ($row['angkatan']  ?? ''),
            'tahun_lulus'         => (string) ($row['tahun_lulus'] ?? ''),
            'jenjang_selanjutnya' => $row['jenjang_selanjutnya'] ?? '',
            'nama_sekolah_lanjut' => $row['nama_sekolah_lanjut'] ?? null,
            'nama_universitas'    => $row['nama_universitas']    ?? null,
            'jurusan'             => $row['jurusan']             ?? null,
            'nama_perusahaan'     => $row['nama_perusahaan']     ?? null,
            'posisi_kerja'        => $row['posisi_kerja']        ?? null,
            'jenis_usaha'         => $row['jenis_usaha']         ?? null,
        ];
    }

    public function model(array $row)
    {
        // Skip kalau NISN sudah ada
        if (Alumni::where('nisn', $row['nisn'])->exists()) {
            $this->skippedCount++;
            return null;
        }

        // Skip kalau email sudah ada
        if (Alumni::where('email', $row['email'])->exists() || Pengguna::where('email', $row['email'])->exists()) {
            $this->skippedCount++;
            return null;
        }

        $alumni = Alumni::create([
            'nisn'                => $row['nisn'],
            'nama_lengkap'        => $row['nama_lengkap'],
            'jenis_kelamin'       => $row['jenis_kelamin'],
            'agama'               => $row['agama'],
            'tempat_lahir'        => $row['tempat_lahir'],
            'tanggal_lahir'       => $this->parseDate($row['tanggal_lahir']),
            'alamat_domisili'     => $row['alamat_domisili'],
            'no_telp'             => $row['no_telp'],
            'email'               => $row['email'],
            'angkatan'            => $row['angkatan'],
            'tahun_lulus'         => $row['tahun_lulus'],
            'jenjang_selanjutnya' => $row['jenjang_selanjutnya'],
            'nama_sekolah_lanjut' => $row['nama_sekolah_lanjut'] ?: null,
            'nama_universitas'    => $row['nama_universitas']    ?: null,
            'jurusan'             => $row['jurusan']             ?: null,
            'nama_perusahaan'     => $row['nama_perusahaan']     ?: null,
            'posisi_kerja'        => $row['posisi_kerja']        ?: null,
            'jenis_usaha'         => $row['jenis_usaha']         ?: null,
            'created_by'          => Auth::id(),
            'updated_by'          => Auth::id(),
        ]);

        $plainPassword = Str::random(8);

        Pengguna::create([
            'nama_pengguna'     => Str::slug($row['nama_lengkap']) . '_' . $alumni->id_alumni,
            'email'             => $row['email'],
            'kata_sandi'        => Hash::make($plainPassword),
            'jenis_pengguna'    => Pengguna::ALUMNI,
            'id_alumni'         => $alumni->id_alumni,
            'id_sekolah'        => Auth::user()->id_sekolah,
            'email_verified_at' => now(),
            'created_by'        => Auth::id(),
            'updated_by'        => Auth::id(),
        ]);

        \Log::info("Alumni {$row['nama_lengkap']} diimport, password: {$plainPassword}");

        $this->importedCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'nisn'                => 'required|string|max:20',
            'nama_lengkap'        => 'required|string|max:255',
            'jenis_kelamin'       => 'required|in:Laki-laki,Perempuan',
            'agama'               => 'required|string|max:50',
            'tempat_lahir'        => 'required|string|max:100',
            'tanggal_lahir'       => 'required',
            'alamat_domisili'     => 'required|string',
            'no_telp'             => 'required|string|max:20',
            'email'               => 'required|email',
            'angkatan'            => 'required|string|max:10',
            'tahun_lulus'         => 'required|string',
            'jenjang_selanjutnya' => 'required|in:SMK/MA/SMA,Kuliah,Kerja,Wirausaha',
            'nama_sekolah_lanjut' => 'nullable|string|max:255',
            'nama_universitas'    => 'nullable|string|max:255',
            'jurusan'             => 'nullable|string|max:255',
            'nama_perusahaan'     => 'nullable|string|max:255',
            'posisi_kerja'        => 'nullable|string|max:255',
            'jenis_usaha'         => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nisn.required'                => 'NISN wajib diisi',
            'nama_lengkap.required'        => 'Nama lengkap wajib diisi',
            'email.required'               => 'Email wajib diisi',
            'email.email'                  => 'Format email tidak valid',
            'jenis_kelamin.in'             => 'Jenis kelamin harus Laki-laki atau Perempuan',
            'jenjang_selanjutnya.required' => 'Jenjang selanjutnya wajib dipilih',
            'jenjang_selanjutnya.in'       => 'Jenjang tidak valid. Pilih: SMK/MA/SMA, Kuliah, Kerja, atau Wirausaha',
        ];
    }

    private function parseDate($date)
    {
        if (!$date) return null;

        // Handle Excel serial number
        if (is_numeric($date)) {
            $unix = ($date - 25569) * 86400;
            return date('Y-m-d', $unix);
        }

        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'];
        foreach ($formats as $format) {
            $parsed = \DateTime::createFromFormat($format, $date);
            if ($parsed) {
                return $parsed->format('Y-m-d');
            }
        }

        return date('Y-m-d', strtotime($date));
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }
}