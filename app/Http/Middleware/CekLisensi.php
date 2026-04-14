<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\LisensiSekolah;
use Symfony\Component\HttpFoundation\Response;

class CekLisensi
{
    /**
     * Middleware ini hanya berlaku untuk role admin_sekolah_luar.
     * Superadmin, admin_smp, guru_smp → bebas, tidak dicek.
     *
     * Alur:
     * 1. Kalau user bukan admin_sekolah_luar → lewat aja
     * 2. Kalau belum aktivasi lisensi → redirect ke halaman aktivasi
     * 3. Kalau lisensi expired → redirect ke halaman expired
     * 4. Kalau lisensi aktif → lanjut
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Bukan admin sekolah luar → skip pengecekan
        if (!$user || $user->jenis_pengguna !== 'admin_sekolah_luar') {
            return $next($request);
        }

        // Halaman yang dikecualikan (boleh diakses walau belum/expired lisensi)
        $kecualikan = [
            'lisensi/aktivasi',
            'lisensi/expired',
            'logout',
        ];

        foreach ($kecualikan as $path) {
            if ($request->is($path)) {
                return $next($request);
            }
        }

        // Ambil lisensi user
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)
                                  ->latest('created_at')
                                  ->first();

        // Tidak punya lisensi sama sekali → ke aktivasi
        if (!$lisensi) {
            return redirect()->route('lisensi.aktivasi')
                             ->with('warning', 'Anda belum memiliki lisensi. Silakan masukkan kode lisensi Anda.');
        }

        // Auto-update status kalau sudah melewati tanggal expired
        $lisensi->cekDanUpdateStatus();

        // Belum diaktivasi → ke halaman aktivasi
        if (!$lisensi->sudah_diaktivasi) {
            return redirect()->route('lisensi.aktivasi')
                             ->with('info', 'Silakan aktifkan lisensi Anda terlebih dahulu.');
        }

        // Lisensi expired atau suspended → ke halaman expired
        if (!$lisensi->isAktif()) {
            return redirect()->route('lisensi.expired')
                             ->with('error', 'Lisensi Anda telah berakhir. Hubungi administrator untuk perpanjangan.');
        }

        // Lisensi aktif → lanjut, share data lisensi ke semua view
        view()->share('lisensi', $lisensi);

        return $next($request);
    }
}