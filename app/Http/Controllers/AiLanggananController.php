<?php

namespace App\Http\Controllers;

use App\Models\AiLangganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class AiLanggananController extends Controller
{
    /**
     * Inisialisasi Konfigurasi Midtrans
     */
    private function initMidtrans()
{
    // Cara terbaru untuk setting Midtrans Config
    \Midtrans\Config::$serverKey   = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = config('midtrans.is_production');
    \Midtrans\Config::$isSanitized  = config('midtrans.is_sanitized');
    \Midtrans\Config::$is3ds        = config('midtrans.is_3ds');
    
    // Merchant ID biasanya tidak wajib di-set secara static di versi baru, 
    // tapi kalau mau di-set, pastikan variabelnya benar. 
    // Jika masih error di baris merchantId, hapus saja baris di bawah ini:
    // \Midtrans\Config::$merchantId = config('midtrans.merchant_id'); 
}

    // --- Superadmin: List Langganan ---
    public function index(Request $request)
    {
        $query = AiLangganan::with(['pengguna', 'sekolah']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $langgananList = $query->latest()->paginate(15);
        $stats = [
            'pending' => AiLangganan::where('status', 'pending')->count(),
            'aktif'   => AiLangganan::where('status', 'aktif')->count(),
            'total'   => AiLangganan::count(),
        ];

        return view('superadmin.ai_langganan.index', compact('langgananList', 'stats'));
    }

    /**
     * AJAX: Ambil Snap Token Midtrans
     */
   public function getSnapToken(Request $request)
{
    $this->initMidtrans();

    // 1. Validasi Input
    $request->validate([
'paket' => 'required|in:bulanan,tiga_bulan,enam_bulan,tahunan',
    ]);

    $pengguna = Auth::user();
    $paket    = $request->paket;
    
    // Ambil harga dari config/midtrans.php
    $harga = config("midtrans.harga.$paket");

    if (!$harga) {
        return response()->json(['error' => 'Harga paket tidak ditemukan.'], 500);
    }

    // --- PERBAIKAN: Validasi id_sekolah ---
    // Pastikan user punya id_sekolah agar database tidak error
    if (!$pengguna->id_sekolah) {
        return response()->json([
            'error' => 'Akun Anda tidak terhubung dengan data sekolah. Silakan hubungi admin.'
        ], 422);
    }

    $orderId = 'AI-' . $pengguna->id_pengguna . '-' . time();

    try {
        // 2. Simpan atau Update Data di Database
        $langganan = AiLangganan::updateOrCreate(
            ['id_pengguna' => $pengguna->id_pengguna],
            [
                'id_sekolah'  => $pengguna->id_sekolah,
                'paket'       => $paket,
                'status'      => 'pending',
                'order_id'    => $orderId,
            ]
        );

        // 3. Parameter Midtrans
        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int)$harga,
            ],
            'customer_details' => [
                'first_name' => $pengguna->nama_pengguna,
                'email'      => $pengguna->email,
            ],
            'item_details' => [[
                'id'       => $paket,
                'price'    => (int)$harga,
                'quantity' => 1,
                'name'     => 'Langganan AI - ' . ucfirst(str_replace('_', ' ', $paket)),
            ]],
            'callbacks' => [
                'finish' => route('ai_langganan.finish'),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        return response()->json([
            'token'    => $snapToken,
            'order_id' => $orderId
        ]);

    } catch (\Exception $e) {
        Log::error('Midtrans/DB Error: ' . $e->getMessage());
        return response()->json(['error' => 'Gagal memproses transaksi: ' . $e->getMessage()], 500);
    }
}

    /**
     * REDIRECT: Setelah Pembayaran Selesai
     */
    public function finish(Request $request)
    {
        $this->initMidtrans();
        
        $orderId = $request->order_id;
        
        try {
            $status = Transaction::status($orderId);
            $langganan = AiLangganan::where('order_id', $orderId)->first();

            if (!$langganan) {
                return redirect()->route('dashboard')->with('error', 'Data tidak ditemukan.');
            }

            // Cek status Midtrans (settlement / capture)
            if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                $this->aktivasiLangganan($langganan);
                return redirect()->route('dashboard')->with('success', 'Pembayaran Berhasil!');
            }

            return redirect()->route('dashboard')->with('info', 'Pembayaran sedang diproses.');

        } catch (\Exception $e) {
            Log::error('Finish Page Error: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Gagal verifikasi.');
        }
    }

   private function aktivasiLangganan($langganan)
{
    $durasi = [
        'bulanan'    => 30,
        'tiga_bulan' => 90,
        'enam_bulan' => 180,
        'tahunan'    => 365
    ];

    $hari = $durasi[$langganan->paket] ?? 30;

    // 1. Update AI Langganan
    $langganan->update([
        'status'          => 'aktif',
        'tanggal_mulai'   => now(),
        'tanggal_expired' => now()->addDays($hari),
        'diverifikasi_at' => now(),
    ]);

    // 2. Update Lisensi Sekolah juga
    $lisensi = \App\Models\LisensiSekolah::where('id_pengguna', $langganan->id_pengguna)->latest()->first();

    if ($lisensi) {
        // Kalau lisensi masih aktif, tambahkan hari dari sekarang expired
        $mulaiDari = $lisensi->tanggal_expired->isFuture() 
                        ? $lisensi->tanggal_expired 
                        : now();

        $lisensi->update([
            'status_lisensi'  => 'aktif',
            'tanggal_expired' => $mulaiDari->addDays($hari),
        ]);
    } else {
        // Kalau belum ada lisensi, buat baru
        \App\Models\LisensiSekolah::create([
            'id_pengguna'     => $langganan->id_pengguna,
            'kode_lisensi'    => \App\Models\LisensiSekolah::generateKode(),
            'tipe_lisensi'    => 'berbayar',
            'tanggal_mulai'   => now(),
            'tanggal_expired' => now()->addDays($hari),
            'status_lisensi'  => 'aktif',
            'sudah_diaktivasi'=> true,
            'aktivasi_at'     => now(),
        ]);
    }
}
}