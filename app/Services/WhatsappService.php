<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.fonnte.token', '');
    }

    public function send(string $nomorWa, string $pesan): bool
    {
        if (empty($this->token)) {
            Log::warning('FONNTE_TOKEN belum diset di .env');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post('https://api.fonnte.com/send', [
                'target'  => $nomorWa,
                'message' => $pesan,
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('WA Error: ' . $e->getMessage());
            return false;
        }
    }

    public function notifRequestPerpanjang(
        string $nomorSuperadmin,
        string $namaAdmin,
        string $kodeLisensi,
        string $tipeRequest,
        string $nomorAdmin
    ): bool {
        $pesan = "📋 *REQUEST PERPANJANG LISENSI*\n\n"
            . "👤 Admin    : {$namaAdmin}\n"
            . "🔑 Kode     : {$kodeLisensi}\n"
            . "📦 Paket    : {$tipeRequest}\n"
            . "📞 Kontak   : {$nomorAdmin}\n\n"
            . "Cek panel superadmin untuk proses perpanjangan.";

        return $this->send($nomorSuperadmin, $pesan);
    }

    public function notifLisensiDiperpanjang(
        string $nomorAdmin,
        string $namaAdmin,
        string $kodeLisensi,
        string $expiredBaru
    ): bool {
        $pesan = "✅ *LISENSI DIPERPANJANG*\n\n"
            . "Halo {$namaAdmin},\n"
            . "Lisensi Anda telah berhasil diperpanjang!\n\n"
            . "🔑 Kode     : {$kodeLisensi}\n"
            . "📅 Aktif s/d: {$expiredBaru}\n\n"
            . "Terima kasih telah berlangganan Sistem Alumni.";

        return $this->send($nomorAdmin, $pesan);
    }

    public function notifHampirExpired(
        string $nomorAdmin,
        string $namaAdmin,
        string $kodeLisensi,
        int $sisaHari
    ): bool {
        $pesan = "⚠️ *PERINGATAN LISENSI*\n\n"
            . "Halo {$namaAdmin},\n"
            . "Lisensi Anda ({$kodeLisensi}) akan berakhir dalam *{$sisaHari} hari*.\n\n"
            . "Segera hubungi superadmin untuk perpanjang lisensi.";

        return $this->send($nomorAdmin, $pesan);
    }
}