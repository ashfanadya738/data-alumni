<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LisensiSekolah;

class LisensiController extends Controller
{
    /**
     * Halaman form aktivasi lisensi
     */
    public function aktivasiForm()
    {
        $user    = auth()->user();
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)->latest()->first();

        // Kalau sudah aktif → redirect dashboard
        if (
            $lisensi &&
            $lisensi->sudah_diaktivasi &&
            $lisensi->aktivasi_at &&
            $lisensi->isAktif()
        ) {
            return redirect()->route('dashboard')->with('info', 'Lisensi Anda sudah aktif.');
        }

        return view('lisensi.aktivasi', compact('lisensi'));
    }

    /**
     * Proses aktivasi kode lisensi
     */
    public function aktivasiProses(Request $request)
    {
        $request->validate([
            'kode_lisensi' => 'required|string',
        ], [
            'kode_lisensi.required' => 'Kode lisensi wajib diisi.',
        ]);

        $user = auth()->user();
        $kode = strtoupper(trim($request->kode_lisensi));

        // Cari lisensi berdasarkan kode dan milik user ini
        $lisensi = LisensiSekolah::where('kode_lisensi', $kode)
                                  ->where('id_pengguna', $user->id_pengguna)
                                  ->first();

        // Kode tidak ditemukan / bukan milik user ini
        if (!$lisensi) {
            return back()->withErrors([
                'kode_lisensi' => 'Kode lisensi tidak valid atau bukan milik akun Anda.'
            ]);
        }

        // Kode sudah pernah diaktivasi
        if ($lisensi->sudah_diaktivasi) {
            return back()->withErrors([
                'kode_lisensi' => 'Kode lisensi ini sudah pernah diaktivasi.'
            ]);
        }

        // Cek apakah tanggal_expired ada dan sudah kadaluarsa
        if (!$lisensi->tanggal_expired || $lisensi->tanggal_expired->isPast()) {
            $lisensi->update(['status_lisensi' => 'expired']);
            return back()->withErrors([
                'kode_lisensi' => 'Kode lisensi ini sudah kadaluarsa. Hubungi administrator.'
            ]);
        }

        // Aktivasi atomik — mencegah race condition double submit
        $updated = LisensiSekolah::where('id_lisensi', $lisensi->id_lisensi)
                                  ->where('sudah_diaktivasi', false)
                                  ->update([
                                      'sudah_diaktivasi' => true,
                                      'aktivasi_at'      => now(),
                                      'status_lisensi'   => 'aktif',
                                  ]);

        if (!$updated) {
            return back()->withErrors([
                'kode_lisensi' => 'Kode lisensi ini sudah pernah diaktivasi.'
            ]);
        }

        // Refresh data dari DB agar tidak stale
        $lisensi = $lisensi->fresh();

        return redirect()->route('dashboard')
                         ->with('success', '🎉 Lisensi berhasil diaktivasi! Selamat datang di Sistem Alumni. Masa berlaku Anda hingga ' . $lisensi->tanggal_expired->format('d/m/Y') . '.');
    }

    /**
     * Halaman lisensi expired
     */
    public function expired()
    {
        $user    = auth()->user();
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)->latest()->first();

        return view('lisensi.expired', compact('lisensi'));
    }

    /**
     * Info lisensi saat ini (opsional, untuk halaman profil/setting)
     */
    public function info()
    {
        $user    = auth()->user();
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)->latest()->first();

        return view('lisensi.info', compact('lisensi'));
    }
}