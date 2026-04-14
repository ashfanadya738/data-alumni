<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Pengguna;
use App\Models\Sekolah;
use App\Mail\AlumniCredentialsMail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AlumniExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AlumniController extends Controller
{
    // ── INDEX ─────────────────────────────────────────────────────────
    public function index()
    {
        $user         = Auth::user();
        $isSuperAdmin = $user->jenis_pengguna === Pengguna::SUPERADMIN;

        if ($isSuperAdmin) {
            $alumni      = Alumni::with(['createdBy.sekolah'])
                                 ->orderBy('tahun_lulus', 'desc')
                                 ->orderBy('nama_lengkap')
                                 ->get();
            $sekolahList = Sekolah::orderBy('nama_sekolah')->get();
        } else {
            $alumni = Alumni::whereHas('createdBy', function ($q) use ($user) {
                                $q->where('id_sekolah', $user->id_sekolah);
                            })
                            ->orderBy('tahun_lulus', 'desc')
                            ->orderBy('nama_lengkap')
                            ->get();
            $sekolahList = collect();
        }

        return view('alumni.index', compact('alumni', 'sekolahList'));
    }

    // Tambahkan method ini di dalam AlumniController, setelah method index()

public function cetakPdf(Request $request)
    {
        $user         = Auth::user();
        $isSuperAdmin = $user->jenis_pengguna === Pengguna::SUPERADMIN;

        if ($isSuperAdmin) {
            $alumni      = Alumni::with(['createdBy.sekolah'])
                                 ->orderBy('tahun_lulus', 'desc')
                                 ->orderBy('nama_lengkap')
                                 ->get();
            $namaSekolah = 'Semua Sekolah';
        } else {
            $alumni = Alumni::whereHas('createdBy', function ($q) use ($user) {
                                $q->where('id_sekolah', $user->id_sekolah);
                            })
                            ->orderBy('tahun_lulus', 'desc')
                            ->orderBy('nama_lengkap')
                            ->get();
            $namaSekolah = \App\Models\Sekolah::find($user->id_sekolah)?->nama_sekolah ?? 'Sekolah';
        }

        if ($request->filled('angkatan')) {
            $alumni = $alumni->where('angkatan', $request->angkatan);
        }
        if ($request->filled('tahun_lulus')) {
            $alumni = $alumni->where('tahun_lulus', $request->tahun_lulus);
        }
        if ($request->filled('jenis_kelamin')) {
            $alumni = $alumni->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $dicetak  = now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm');
        $namaFile = 'data-alumni-' . now()->format('Ymd-His') . '.pdf';

       $pdf = Pdf::loadView('alumni.cetak-pdf', compact('alumni', 'namaSekolah', 'dicetak'))
    ->setPaper('a4', 'landscape')
    ->setOptions([
        'defaultFont'          => 'sans-serif',
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled'      => false,
        'dpi'                  => 150,
    ]);

        return $pdf->download($namaFile);
    }

    // ── CREATE ────────────────────────────────────────────────────────
    public function create()
    {
        return view('alumni.create');
    }

    // ── STORE ─────────────────────────────────────────────────────────
   public function store(Request $request)
{
    $request->validate([
        'nisn'                => 'required|string|max:20|unique:alumni,nisn',
        'nama_lengkap'        => 'required|string|max:255',
        'jenis_kelamin'       => 'required|in:Laki-laki,Perempuan',
        'agama'               => 'required|string|max:50',
        'tempat_lahir'        => 'required|string|max:100',
        'tanggal_lahir'       => 'required|date',
        'alamat_domisili'     => 'required|string',
        'no_telp'             => 'required|string|max:20',
        'email'               => 'required|email|unique:alumni,email|unique:pengguna,email',
        'angkatan'            => 'required|string|max:10',
        'tahun_lulus'         => 'required|integer|min:1990|max:2099',
        'foto'                => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'jenjang_selanjutnya' => 'required|string|in:SMK/MA/SMA,Kuliah,Kerja,Wirausaha',
    ]);

    // ── Upload Foto ─────────────────────────
    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('alumni/foto', 'public');
    }

    // ── Simpan Alumni ───────────────────────
    $alumni = Alumni::create([
        'nisn'                => $request->nisn,
        'nama_lengkap'        => $request->nama_lengkap,
        'jenis_kelamin'       => $request->jenis_kelamin,
        'agama'               => $request->agama,
        'tempat_lahir'        => $request->tempat_lahir,
        'tanggal_lahir'       => $request->tanggal_lahir,
        'alamat_domisili'     => $request->alamat_domisili,
        'no_telp'             => $request->no_telp,
        'email'               => $request->email,
        'angkatan'            => $request->angkatan,
        'tahun_lulus'         => $request->tahun_lulus,
        'foto'                => $fotoPath,
        'jenjang_selanjutnya' => $request->jenjang_selanjutnya,
        'created_by'          => Auth::id(),
        'updated_by'          => Auth::id(),
    ]);

    // ── Generate password ───────────────────
    $plainPassword = Str::random(8);

    // ── Buat akun pengguna alumni ───────────
   \DB::table('pengguna')->insert([
    'nama_pengguna'     => Str::slug($request->nama_lengkap) . '_' . $alumni->id_alumni,
    'email'             => $request->email,
    'kata_sandi'        => bcrypt($plainPassword),
    'jenis_pengguna'    => Pengguna::ALUMNI,
    'id_alumni'         => $alumni->id_alumni,
    'id_sekolah'        => Auth::user()->id_sekolah,
    'email_verified_at' => now(), // tambahkan ini
    'created_by'        => Auth::id(),
    'updated_by'        => Auth::id(),
    'created_at'        => now(),
    'updated_at'        => now(),
]);

    // ── Ambil nama sekolah ──────────────────
    $namaSekolah = Sekolah::find(Auth::user()->id_sekolah)?->nama_sekolah ?? 'Sekolah';

    // ── Kirim email kredensial ──────────────
    try {

        Mail::to($request->email)
            ->send(new AlumniCredentialsMail(
                $request->nama_lengkap,
                $namaSekolah,
                $request->email,
                $plainPassword
            ));

        return redirect()
            ->route('alumni.index')
            ->with('success', 'Alumni berhasil ditambahkan dan email login telah dikirim.');

    } catch (\Exception $e) {

        \Log::error('Email gagal dikirim: ' . $e->getMessage());

        return redirect()
            ->route('alumni.index')
            ->with('warning', 'Alumni berhasil ditambahkan, tetapi email gagal dikirim. Password: ' . $plainPassword);
    }
}


 public function importForm()
    {
        return view('alumni.import');
    }
 
    // ── IMPORT PROSES ─────────────────────────────────────────────────
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Pilih file terlebih dahulu.',
            'file.mimes'    => 'Format file harus xlsx, xls, atau csv.',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);
 
        $import = new AlumniImport();
 
        Excel::import($import, $request->file('file'));
 
        $imported = $import->importedCount;
        $skipped  = $import->skippedCount;
        $failures = count($import->failures());
        $errors   = count($import->errors());
 
        $message = "Import selesai: {$imported} data berhasil diimpor.";
        if ($skipped > 0) {
            $message .= " {$skipped} data dilewati (NISN/email sudah terdaftar).";
        }
        if ($failures + $errors > 0) {
            $message .= " " . ($failures + $errors) . " data gagal (format tidak sesuai).";
        }
 
        return redirect()
            ->route('alumni.index')
            ->with('success', $message);
    }


// ── DASHBOARD ALUMNI ──────────────────────────────────────────────
public function dashboard()
{
    $user   = Auth::user();
    $alumni = Alumni::where('id_alumni', $user->id_alumni)->first();

    return view('alumni.dashboard', compact('alumni'));
}

    // ── SHOW ──────────────────────────────────────────────────────────
    public function show($id)
    {
        $alumni = Alumni::with(['orangTua', 'createdBy'])->findOrFail($id);
        $this->authorizeAlumni($alumni);
        return view('alumni.show', compact('alumni'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────
    public function edit($id)
    {
        $alumni = Alumni::findOrFail($id);
        $this->authorizeAlumni($alumni);
        return view('alumni.edit', compact('alumni'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);
        $this->authorizeAlumni($alumni);

        $request->validate([
            'nisn'            => 'required|string|max:20|unique:alumni,nisn,' . $id . ',id_alumni',
            'nama_lengkap'    => 'required|string|max:255',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'agama'           => 'required|string|max:50',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'alamat_domisili' => 'required|string',
            'no_telp'         => 'required|string|max:20',
            'email'           => 'required|email|unique:alumni,email,' . $id . ',id_alumni',
            'angkatan'        => 'required|string|max:10',
            'tahun_lulus'     => 'required|integer|min:1990|max:2099',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['_token', '_method', 'foto']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($alumni->foto) {
                \Storage::disk('public')->delete($alumni->foto);
            }
            $data['foto'] = $request->file('foto')->store('alumni/foto', 'public');
        }

        $data['updated_by'] = Auth::id();
        $alumni->update($data);

        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    // Tampilkan halaman edit profil
public function editProfile()
{
    $alumni = auth()->user()->alumni;
    return view('alumni.update-profil', compact('alumni'));
}

  public function updateProfile(Request $request)
{
    $alumni = auth()->user()->alumni; // sesuaikan relasi

    $request->validate([
        'nama_lengkap'      => 'required|string|max:255',
        'tempat_lahir'      => 'required|string|max:100',
        'tanggal_lahir'     => 'required|date',
        'agama'             => 'nullable|string',
        'alamat_domisili'   => 'required|string|max:255',
        'no_telp'           => 'required|string|max:20',
        'email'             => 'required|email|max:255',
        'jenjang_selanjutnya' => 'nullable|string',

        // Sub jenjang
        'nama_sekolah_lanjut' => 'nullable|string|max:255',
        'nama_universitas'    => 'nullable|string|max:255',
        'jurusan'             => 'nullable|string|max:255',
        'nama_perusahaan'     => 'nullable|string|max:255',
        'posisi_kerja'        => 'nullable|string|max:255',
        'jenis_usaha'         => 'nullable|string|max:255',

        // Password opsional
        'password'            => 'nullable|string|min:8|confirmed',
    ]);

    // Update data alumni
    $alumni->update([
        'nama_lengkap'        => $request->nama_lengkap,
        'tempat_lahir'        => $request->tempat_lahir,
        'tanggal_lahir'       => $request->tanggal_lahir,
        'agama'               => $request->agama,
        'alamat_domisili'     => $request->alamat_domisili,
        'no_telp'             => $request->no_telp,
        'email'               => $request->email,
        'jenjang_selanjutnya' => $request->jenjang_selanjutnya,

        // Sub jenjang - simpan semua, null jika kosong
        'nama_sekolah_lanjut' => $request->nama_sekolah_lanjut,
        'nama_universitas'    => $request->nama_universitas,
        'jurusan'             => $request->jurusan,
        'nama_perusahaan'     => $request->nama_perusahaan,
        'posisi_kerja'        => $request->posisi_kerja,
        'jenis_usaha'         => $request->jenis_usaha,
    ]);

    // Update password jika diisi
    if ($request->filled('password')) {
        auth()->user()->update([
            'password' => bcrypt($request->password),
        ]);
    }

return redirect()->route('alumni.show', $alumni->id_alumni)->with('success', 'Profil berhasil diperbarui! Kamu sekarang bisa cetak kartu alumni.');
}

 
public function exportExcel(Request $request)
{
    $user = Auth::user();
    $isSuperAdmin = $user->jenis_pengguna === Pengguna::SUPERADMIN;

    if ($isSuperAdmin) {
        $alumni = Alumni::with(['createdBy.sekolah'])
            ->orderBy('tahun_lulus', 'desc')
            ->orderBy('nama_lengkap')
            ->get();
        $namaSekolah = 'Semua Sekolah';
    } else {
        $alumni = Alumni::whereHas('createdBy', function ($q) use ($user) {
            $q->where('id_sekolah', $user->id_sekolah);
        })
        ->orderBy('tahun_lulus', 'desc')
        ->orderBy('nama_lengkap')
        ->get();
        $namaSekolah = Sekolah::find($user->id_sekolah)?->nama_sekolah ?? 'Sekolah';
    }

    // Filter
    if ($request->filled('angkatan')) {
        $alumni = $alumni->where('angkatan', $request->angkatan);
    }
    if ($request->filled('tahun_lulus')) {
        $alumni = $alumni->where('tahun_lulus', $request->tahun_lulus);
    }
    if ($request->filled('jenis_kelamin')) {
        $alumni = $alumni->where('jenis_kelamin', $request->jenis_kelamin);
    }

    $filename = 'data-alumni-' . date('Y-m-d') . '.xlsx';

    return Excel::download(
        new AlumniExport(
            $alumni,
            $namaSekolah,
            now()->format('d/m/Y H:i'),
            $user->nama_pengguna ?? $user->email
        ),
        $filename
    );
}
 
public function cetakKartu($id)
{
    $alumni  = Alumni::with(['createdBy.sekolah'])->findOrFail($id);
    $this->authorizeAlumni($alumni);
    $sekolah = Sekolah::find(Auth::user()->id_sekolah);

    return view('alumni.kartu', compact('alumni', 'sekolah'));
}

    // ── DESTROY ───────────────────────────────────────────────────────
    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);
        $this->authorizeAlumni($alumni);

        // Hapus akun pengguna alumni
        Pengguna::where('id_alumni', $alumni->id_alumni)->delete();

        // Hapus foto
        if ($alumni->foto) {
            \Storage::disk('public')->delete($alumni->foto);
        }

        $alumni->delete();

        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil dihapus.');
    }

    // ── HELPER: cek akses ─────────────────────────────────────────────
    private function authorizeAlumni(Alumni $alumni): void
    {
        $user = Auth::user();
        if ($user->jenis_pengguna === Pengguna::SUPERADMIN) return;

        // Admin sekolah hanya bisa akses alumni sekolahnya
        $creatorSekolah = $alumni->createdBy?->id_sekolah;
        if ($creatorSekolah !== $user->id_sekolah) {
            abort(403, 'Akses ditolak.');
        }
    }
}