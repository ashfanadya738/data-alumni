<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AlumniPortalController extends Controller
{
    /**
     * Dashboard alumni — hanya lihat data diri sendiri
     */
    public function dashboard()
    {
        $pengguna = Auth::user();
        $alumni   = $pengguna->alumni; // relasi Pengguna → Alumni (belongsTo)

        if (!$alumni) {
            abort(404, 'Data alumni tidak ditemukan. Hubungi admin sekolah Anda.');
        }

        return view('alumni.dashboard', compact('alumni'));
    }

    /**
     * Update jenjang selanjutnya
     */
    public function updateJenjang(Request $request, $id)
    {
        $alumni = Auth::user()->alumni;

        // Pastikan alumni yang login hanya bisa edit datanya sendiri
        if (!$alumni || $alumni->id_alumni != $id) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'jenjang_selanjutnya' => 'required|in:SMK/MA/SMA,Kuliah,Kerja,Wirausaha',
            'nama_sekolah_lanjut' => 'nullable|string|max:255',
            'nama_universitas'    => 'nullable|string|max:255',
            'jurusan'             => 'nullable|string|max:255',
            'nama_perusahaan'     => 'nullable|string|max:255',
            'posisi_kerja'        => 'nullable|string|max:255',
            'jenis_usaha'         => 'nullable|string|max:255',
        ]);

        // Bersihkan field jenjang lain yang tidak relevan
        $jenjangData = [
            'jenjang_selanjutnya' => $request->jenjang_selanjutnya,
            'nama_sekolah_lanjut' => null,
            'nama_universitas'    => null,
            'jurusan'             => null,
            'nama_perusahaan'     => null,
            'posisi_kerja'        => null,
            'jenis_usaha'         => null,
            'updated_by'          => Auth::id(),
        ];

        // Isi hanya field yang relevan
        match($request->jenjang_selanjutnya) {
            'SMK/MA/SMA' => $jenjangData['nama_sekolah_lanjut'] = $request->nama_sekolah_lanjut,
            'Kuliah'     => array_merge($jenjangData, [
                                $jenjangData['nama_universitas'] = $request->nama_universitas,
                                $jenjangData['jurusan']          = $request->jurusan,
                            ]),
            'Kerja'      => array_merge($jenjangData, [
                                $jenjangData['nama_perusahaan']  = $request->nama_perusahaan,
                                $jenjangData['posisi_kerja']     = $request->posisi_kerja,
                            ]),
            'Wirausaha'  => $jenjangData['jenis_usaha'] = $request->jenis_usaha,
            default      => null,
        };

        $alumni->update($jenjangData);

        return redirect()->route('alumni.dashboard')
                         ->with('success', 'Data jenjang selanjutnya berhasil disimpan! ✅');
    }

    /**
     * Ganti password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'password_lama'              => 'required',
            'password_baru'              => 'required|min:8|confirmed',
            'password_baru_confirmation' => 'required',
        ]);

        $pengguna = Auth::user();

        // Cek password lama (pakai kata_sandi karena field-nya berbeda)
        if (!Hash::check($request->password_lama, $pengguna->kata_sandi)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        // Update — mutator setKataSandiAttribute akan auto-bcrypt
        $pengguna->update(['kata_sandi' => $request->password_baru]);

        return redirect()->route('alumni.dashboard')
                         ->with('success', 'Password berhasil diganti! 🔒');
    }
}