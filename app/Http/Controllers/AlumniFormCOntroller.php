<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AlumniFormController extends Controller
{
    /**
     * Halaman login alumni (masukkan email/NISN + password)
     */
    public function showLogin(string $token)
    {
        $alumni = Alumni::where('alumni_token', $token)->firstOrFail();

        // Cek token expired
        if ($alumni->token_expires_at && now()->gt($alumni->token_expires_at)) {
            return view('alumni.form.expired', compact('alumni'));
        }

        return view('alumni.form.login', compact('alumni', 'token'));
    }

    /**
     * Proses login alumni
     */
    public function processLogin(Request $request, string $token)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $alumni = Alumni::where('alumni_token', $token)->firstOrFail();

        if ($alumni->token_expires_at && now()->gt($alumni->token_expires_at)) {
            return back()->with('error', 'Link sudah kedaluwarsa. Hubungi sekolah untuk mendapatkan link baru.');
        }

        if (!Hash::check($request->password, $alumni->alumni_password)) {
            return back()->with('error', 'Password salah. Cek email kamu lagi.');
        }

        // Simpan token di session sebagai "logged in"
        session(['alumni_form_token' => $token, 'alumni_form_id' => $alumni->id_alumni]);

        return redirect()->route('alumni.form.edit', ['token' => $token]);
    }

    /**
     * Form isi/update data alumni
     */
    public function showForm(string $token)
    {
        $this->checkSession($token);
        $alumni = Alumni::with('orangTua')->where('alumni_token', $token)->firstOrFail();

        return view('alumni.form.edit', compact('alumni', 'token'));
    }

    /**
     * Simpan data yang diisi alumni
     */
    public function saveForm(Request $request, string $token)
    {
        $this->checkSession($token);
        $alumni = Alumni::where('alumni_token', $token)->firstOrFail();

        $request->validate([
            'nama_lengkap'        => 'required|string|max:255',
            'tempat_lahir'        => 'nullable|string|max:100',
            'tanggal_lahir'       => 'nullable|date',
            'alamat_domisili'     => 'nullable|string',
            'no_telp'             => 'required|string|max:20',
            'email'               => 'required|email|max:255|unique:alumni,email,' . $alumni->id_alumni . ',id_alumni',
            'foto'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jenjang_selanjutnya' => 'required|in:SMK/MA/SMA,Kuliah,Kerja,Wirausaha',
            'nama_sekolah_lanjut' => 'nullable|string|max:255',
            'nama_universitas'    => 'nullable|string|max:255',
            'jurusan'             => 'nullable|string|max:255',
            'nama_perusahaan'     => 'nullable|string|max:255',
            'posisi_kerja'        => 'nullable|string|max:255',
            'jenis_usaha'         => 'nullable|string|max:255',
        ]);

        $data = $request->except(['foto', '_token', '_method']);
        $data['form_filled_at'] = now();

        if ($request->hasFile('foto')) {
            if ($alumni->foto) Storage::disk('public')->delete($alumni->foto);
            $data['foto'] = $request->file('foto')->store('foto-alumni', 'public');
        }

        $alumni->update($data);

        // Hapus session setelah selesai
        session()->forget(['alumni_form_token', 'alumni_form_id']);

        return redirect()->route('alumni.form.success', ['token' => $token]);
    }

    /**
     * Halaman sukses setelah isi form
     */
    public function success(string $token)
    {
        $alumni = Alumni::where('alumni_token', $token)->firstOrFail();
        return view('alumni.form.success', compact('alumni'));
    }

    // ── Helper ────────────────────────────────────────────────────────────
    private function checkSession(string $token): void
    {
        if (session('alumni_form_token') !== $token) {
            abort(redirect()->route('alumni.form.show', ['token' => $token]));
        }
    }
}