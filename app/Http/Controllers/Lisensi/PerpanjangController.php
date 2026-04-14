<?php

namespace App\Http\Controllers\Lisensi;

use App\Http\Controllers\Controller;
use App\Models\LisensiSekolah;
use App\Models\LisensiRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PerpanjangController extends Controller
{
    // ─── Daftar paket ────────────────────────────────────────────────────────
    private function paketList(): array
    {
        return [
            '3_bulan' => [
                'label'       => '3 Bulan',
                'durasi_hari' => 90,
                'nominal'     => 150000,
                'per_bulan'   => 50000,
                'diskon'      => null,
                'popular'     => false,
            ],
            '6_bulan' => [
                'label'       => '6 Bulan',
                'durasi_hari' => 180,
                'nominal'     => 270000,
                'per_bulan'   => 45000,
                'diskon'      => 10,
                'popular'     => true,
            ],
            '1_tahun' => [
                'label'       => '1 Tahun',
                'durasi_hari' => 365,
                'nominal'     => 480000,
                'per_bulan'   => 40000,
                'diskon'      => 20,
                'popular'     => false,
            ],
        ];
    }

    // ─── Halaman form perpanjang ──────────────────────────────────────────────
    public function form()
    {
        $user    = Auth::user();
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)
                        ->orderByDesc('tanggal_expired')
                        ->first();

        // Cek apakah ada request yang sedang pending/proses
        $requestAktif = null;
        if ($lisensi) {
            $requestAktif = LisensiRequest::where('id_lisensi', $lisensi->id_lisensi)
                ->whereNotIn('status_request', ['ditolak', 'lunas'])
                ->latest()
                ->first();
        }

        $paketList = $this->paketList();

        return view('lisensi.perpanjang-request', compact('lisensi', 'paketList', 'requestAktif'));
    }

    // ─── Kirim request perpanjang ─────────────────────────────────────────────
    public function kirimRequest(Request $request)
    {
        $request->validate([
            'paket'         => 'required|in:3_bulan,6_bulan,1_tahun',
            'no_hp_pemohon' => 'required|string|max:20',
            'catatan'       => 'nullable|string|max:500',
        ]);

        $user    = Auth::user();
        $lisensi = LisensiSekolah::where('id_pengguna', $user->id_pengguna)
                        ->orderByDesc('tanggal_expired')
                        ->firstOrFail();

        // Cegah double request
        $existing = LisensiRequest::where('id_lisensi', $lisensi->id_lisensi)
            ->whereNotIn('status_request', ['ditolak', 'lunas'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Kamu masih punya request yang sedang diproses. Tunggu hingga selesai ya.');
        }

        $paketList = $this->paketList();
        $paket     = $paketList[$request->paket];

        LisensiRequest::create([
            'id_lisensi'      => $lisensi->id_lisensi,
            'id_pengguna'     => $user->id_pengguna,
            'tipe_request'    => $request->paket,
            'no_hp_pemohon'   => $request->no_hp_pemohon,
            'catatan_pemohon' => $request->catatan,
            'status_request'  => 'pending',
        ]);

        // Notif ke superadmin
        $superadmins = \App\Models\Pengguna::where('jenis_pengguna', 'superadmin')->get();
        foreach ($superadmins as $admin) {
            $admin->notify(new \App\Notifications\RequestPerpanjangNotification($lisensi, $user, $paket));
        }

        return redirect()->route('lisensi.perpanjang')
            ->with('success', 'Request perpanjang berhasil dikirim! Superadmin akan segera memproses dan mengirim info pembayaran.');
    }

    // ─── Upload bukti transfer ────────────────────────────────────────────────
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $lisensiRequest = LisensiRequest::where('id_request', $id)
            ->where('id_pengguna', Auth::user()->id_pengguna)
            ->where('status_request', 'menunggu_pembayaran')
            ->firstOrFail();

        $path = $request->file('bukti_transfer')->store('bukti-transfer', 'public');

        $lisensiRequest->update([
            'bukti_transfer'   => $path,
            'bukti_dikirim_at' => now(),
            'status_request'   => 'bukti_dikirim',
        ]);

        return back()->with('success', 'Bukti transfer berhasil dikirim! Superadmin akan memverifikasi dalam 1x24 jam.');
    }
}