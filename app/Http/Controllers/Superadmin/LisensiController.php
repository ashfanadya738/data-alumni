<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\LisensiSekolah;
use App\Models\Pengguna;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use App\Models\LisensiRequest;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LisensiController extends Controller
{
    protected WhatsappService $wa;

    public function __construct(WhatsappService $wa)
    {
        $this->wa = $wa;
    }

    // List semua lisensi
    public function index(Request $request)
{
    $query = LisensiSekolah::with('pengguna')->latest();

    if ($request->filled('status')) {
        $query->where('status_lisensi', $request->status);
    }

    // tambah filter tipe
    if ($request->filled('tipe')) {
        $query->where('tipe_lisensi', $request->tipe);
    }

    if ($request->filled('search')) {
        $query->where(function ($outer) use ($request) {
            $outer->whereHas('pengguna', fn($q) =>
                $q->where('nama_pengguna', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
            )->orWhere('kode_lisensi', 'like', '%' . $request->search . '%');
        });
    }

    $perPage   = in_array($request->limit, [10, 15, 25, 50]) ? (int)$request->limit : 15;
    $lisensies = $query->paginate($perPage)->withQueryString(); // ← ini yang paling penting

    $stats = [
        'total'   => LisensiSekolah::count(),
        'aktif'   => LisensiSekolah::where('status_lisensi', 'aktif')->count(),
        'expired' => LisensiSekolah::where('status_lisensi', 'expired')->count(),
        'hampir'  => LisensiSekolah::where('status_lisensi', 'aktif')
                        ->where('tanggal_expired', '<=', now()->addDays(30))
                        ->count(),
    ];

    return view('lisensi.index', compact('lisensies', 'stats'));
}

    // Detail lisensi
    public function detail($id)
    {
        $lisensi = LisensiSekolah::with('pengguna')->findOrFail($id);
        return view('lisensi.detail', compact('lisensi'));
    }

    // Buat lisensi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_pengguna'  => 'required|exists:pengguna,id_pengguna',
            'tipe_lisensi' => 'required|in:trial,tahunan,2tahun',
            'tanggal_mulai'=> 'required|date',
        ]);

        $durasi = match($request->tipe_lisensi) {
            'trial'  => 30,
            'tahunan'=> 365,
            '2tahun' => 730,
        };

        $mulai   = Carbon::parse($request->tanggal_mulai);
        $expired = $mulai->copy()->addDays($durasi);

        $lisensi = LisensiSekolah::create([
            'id_pengguna'     => $request->id_pengguna,
            'kode_lisensi'    => LisensiSekolah::generateKode(),
            'tipe_lisensi'    => $request->tipe_lisensi,
            'status_lisensi'  => 'aktif',
            'sudah_diaktivasi'=> true,
            'aktivasi_at'     => now(),
            'tanggal_mulai'   => $mulai,
            'tanggal_expired' => $expired,
            'created_by'      => auth()->id(),
        ]);

        // Kirim WA ke admin sekolah
        $pengguna = $lisensi->pengguna;
        if ($pengguna && $pengguna->no_hp) {
            $this->wa->notifLisensiDiperpanjang(
                $pengguna->no_hp,
                $pengguna->nama,
                $lisensi->kode_lisensi,
                $expired->format('d/m/Y')
            );
        }

        return redirect()->route('superadmin.lisensi.index')
            ->with('success', 'Lisensi berhasil dibuat!');
    }

    // Perpanjang lisensi
    public function perpanjang(Request $request, $id)
    {
        $request->validate([
            'tipe_lisensi' => 'required|in:tahunan,2tahun',
            'catatan'      => 'nullable|string|max:255',
        ]);

        $lisensi = LisensiSekolah::with('pengguna')->findOrFail($id);

        $durasi  = $request->tipe_lisensi === 'tahunan' ? 365 : 730;
        $mulai   = $lisensi->isAktif() ? $lisensi->tanggal_expired : now();
        $expired = Carbon::parse($mulai)->addDays($durasi);

        $lisensi->update([
            'tipe_lisensi'    => $request->tipe_lisensi,
            'status_lisensi'  => 'aktif',
            'tanggal_expired' => $expired,
            'sudah_diaktivasi'=> true,
            'updated_by'      => auth()->id(),
        ]);

        // Kirim WA konfirmasi
        $pengguna = $lisensi->pengguna;
        if ($pengguna && $pengguna->no_hp) {
            $this->wa->notifLisensiDiperpanjang(
                $pengguna->no_hp,
                $pengguna->nama,
                $lisensi->kode_lisensi,
                $expired->format('d/m/Y')
            );
        }

        return redirect()->route('lisensi.detail', $id)
            ->with('success', 'Lisensi diperpanjang & notifikasi WA terkirim!');
    }

    // Nonaktifkan lisensi
    public function nonaktifkan($id)
    {
        LisensiSekolah::findOrFail($id)->update([
            'status_lisensi' => 'nonaktif',
            'updated_by'     => auth()->id(),
        ]);

        return back()->with('success', 'Lisensi dinonaktifkan.');
    }

    public function requestIndex()
    {
        $requests = LisensiRequest::with(['pengguna.sekolah', 'lisensi'])
            ->latest()->paginate(15);

        $stats = [
            'pending'      => LisensiRequest::where('status_request', 'pending')->count(),
            'bukti_dikirim'=> LisensiRequest::where('status_request', 'bukti_dikirim')->count(),
            'lunas'        => LisensiRequest::where('status_request', 'lunas')->count(),
        ];

        return view('lisensi.request-index', compact('requests', 'stats'));
    }

    // ── Detail request ──
    public function requestDetail($id)
    {
        $req = LisensiRequest::with(['pengguna.sekolah', 'lisensi'])->findOrFail($id);
        return view('lisensi.request-detail', compact('req'));
    }

    // ── Step 2a: Superadmin setujui + isi info transfer ──
    public function requestSetujui(Request $request, $id)
    {
        $request->validate([
            'nominal_transfer' => 'required|string',
            'nama_bank'        => 'required|string|max:50',
            'no_rekening'      => 'required|string|max:50',
            'atas_nama'        => 'required|string|max:100',
            'batas_transfer'   => 'required|date|after:today',
            'catatan_superadmin' => 'nullable|string',
        ]);

        $req = LisensiRequest::with(['pengguna.sekolah', 'lisensi'])->findOrFail($id);

        $req->update([
            'status_request'    => 'menunggu_pembayaran',
            'nominal_transfer'  => $request->nominal_transfer,
            'nama_bank'         => $request->nama_bank,
            'no_rekening'       => $request->no_rekening,
            'atas_nama'         => $request->atas_nama,
            'batas_transfer'    => $request->batas_transfer,
            'catatan_superadmin'=> $request->catatan_superadmin,
            'dikonfirmasi_oleh' => auth()->id(),
        ]);

        // WA ke admin sekolah berisi info transfer
        $namaSekolah = $req->pengguna->sekolah->nama_sekolah ?? $req->pengguna->nama_pengguna;
        $pesan = "✅ *REQUEST PERPANJANG DISETUJUI*\n\n"
            . "Halo Admin {$namaSekolah},\n"
            . "Request perpanjang lisensi Anda telah disetujui!\n\n"
            . "💳 *Info Transfer:*\n"
            . "Bank       : {$request->nama_bank}\n"
            . "No. Rek    : {$request->no_rekening}\n"
            . "Atas Nama  : {$request->atas_nama}\n"
            . "Nominal    : Rp {$request->nominal_transfer}\n"
            . "Batas      : {$req->batas_transfer->format('d/m/Y')}\n\n"
            . "Setelah transfer, upload bukti di sistem untuk konfirmasi.";

        $this->wa->send($req->pengguna->no_hp ?? $req->no_hp_pemohon, $pesan);

        return response()->json([
        'success' => true,
        'message' => 'Permohonan berhasil disetujui'
    ]);
    }

    // ── Step 2b: Superadmin tolak request ──
    public function requestTolak(Request $request, $id)
    {
        $request->validate(['catatan_superadmin' => 'required|string']);

        $req = LisensiRequest::with(['pengguna', 'lisensi'])->findOrFail($id);
        $req->update([
            'status_request'    => 'ditolak',
            'catatan_superadmin'=> $request->catatan_superadmin,
            'dikonfirmasi_oleh' => auth()->id(),
            'dikonfirmasi_at'   => now(),
        ]);

        $namaSekolah = $req->pengguna->sekolah->nama_sekolah ?? $req->pengguna->nama_pengguna;
        $pesan = "❌ *REQUEST PERPANJANG DITOLAK*\n\n"
            . "Halo Admin {$namaSekolah},\n"
            . "Maaf, request perpanjang lisensi Anda ditolak.\n\n"
            . "Alasan: {$request->catatan_superadmin}\n\n"
            . "Silakan hubungi kami untuk info lebih lanjut.";

        $this->wa->send($req->pengguna->no_hp ?? $req->no_hp_pemohon, $pesan);

        return redirect()->route('superadmin.lisensi.request.index')
            ->with('success', 'Request ditolak.');
    }

    // ── Step 4a: Superadmin konfirmasi lunas → perpanjang lisensi ──
    public function requestKonfirmasiLunas($id)
    {
        $req = LisensiRequest::with(['pengguna.sekolah', 'lisensi'])->findOrFail($id);

        if ($req->status_request !== 'bukti_dikirim') {
            return back()->with('error', 'Status tidak valid.');
        }

        $durasi  = $req->tipe_request === 'tahunan' ? 365 : 730;
        $lisensi = $req->lisensi;
        $mulai   = $lisensi->isAktif() ? $lisensi->tanggal_expired : now();
        $expired = \Carbon\Carbon::parse($mulai)->addDays($durasi);

        // Perpanjang lisensi
        $lisensi->update([
            'tipe_lisensi'    => $req->tipe_request,
            'status_lisensi'  => 'aktif',
            'tanggal_expired' => $expired,
            'sudah_diaktivasi'=> true,
            'updated_by'      => auth()->id(),
        ]);

        // Update request
        $req->update([
            'status_request'   => 'lunas',
            'dikonfirmasi_oleh'=> auth()->id(),
            'dikonfirmasi_at'  => now(),
        ]);

        // WA ke admin sekolah
        $namaSekolah = $req->pengguna->sekolah->nama_sekolah ?? $req->pengguna->nama_pengguna;
        $this->wa->notifLisensiDiperpanjang(
            $req->pengguna->no_hp ?? $req->no_hp_pemohon,
            $namaSekolah,
            $lisensi->kode_lisensi,
            $expired->format('d/m/Y')
        );

        return redirect()->route('superadmin.lisensi.request.index')
            ->with('success', 'Pembayaran dikonfirmasi & lisensi berhasil diperpanjang!');
    }

    // ── Step 4b: Superadmin tolak bukti transfer ──
    public function requestTolakBukti(Request $request, $id)
    {
        $request->validate(['catatan_tolak_bukti' => 'required|string']);

        $req = LisensiRequest::with(['pengguna', 'lisensi'])->findOrFail($id);
        $req->update([
            'status_request'      => 'bukti_ditolak',
            'catatan_tolak_bukti' => $request->catatan_tolak_bukti,
        ]);

        $namaSekolah = $req->pengguna->sekolah->nama_sekolah ?? $req->pengguna->nama_pengguna;
        $pesan = "⚠️ *BUKTI TRANSFER DITOLAK*\n\n"
            . "Halo Admin {$namaSekolah},\n"
            . "Bukti transfer Anda tidak dapat diverifikasi.\n\n"
            . "Alasan: {$request->catatan_tolak_bukti}\n\n"
            . "Silakan upload ulang bukti transfer yang valid.";

        $this->wa->send($req->pengguna->no_hp ?? $req->no_hp_pemohon, $pesan);

        return back()->with('success', 'Bukti ditolak & notifikasi WA terkirim.');
    }
}