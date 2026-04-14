<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PermohonanSekolah;
use App\Models\Pengguna;
use App\Models\LisensiSekolah;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CheckMidtransPayment extends Command
{
    protected $signature = 'midtrans:check-payment';
    protected $description = 'Check pending payments from Midtrans';

    public function handle()
    {
        $pendingPayments = PermohonanSekolah::where('status_permohonan', 'pending_payment')
            ->where('tipe_daftar', 'langganan')
            ->whereNotNull('midtrans_order_id')
            ->get();

        if ($pendingPayments->isEmpty()) {
            $this->info('No pending payments found.');
            return;
        }

        $serverKey = config('midtrans.server_key');

        foreach ($pendingPayments as $payment) {
            try {
                $response = Http::withBasicAuth($serverKey, '')
                    ->get("https://api.sandbox.midtrans.com/v2/{$payment->midtrans_order_id}/status");

                if ($response->successful()) {
                    $data = $response->json();
                    $status = $data['transaction_status'];

                    if ($status == 'settlement' || $status == 'capture') {
                        $this->processSuccessfulPayment($payment);
                    }
                }
            } catch (\Exception $e) {
                Log::error('[POLLING] Error: ' . $e->getMessage());
            }
        }
    }

    private function processSuccessfulPayment($permohonan)
    {
        DB::beginTransaction();
        try {
            $permohonan->update(['status_permohonan' => 'disetujui']);

            $pengguna = Pengguna::find($permohonan->id_pengguna);
            if ($pengguna) {
                $pengguna->update(['email_verified_at' => now()]);
            }

            $kode_lisensi = LisensiSekolah::generateKode();
            $tgl_mulai = now();
            $tgl_expired = now()->addDays($permohonan->durasi_hari ?? 30);

            LisensiSekolah::create([
                'id_pengguna' => $permohonan->id_pengguna,
                'kode_lisensi' => $kode_lisensi,
                'tipe_lisensi' => 'berbayar',
                'tanggal_mulai' => $tgl_mulai,
                'tanggal_expired' => $tgl_expired,
                'status_lisensi' => 'aktif',
                'sudah_diaktivasi' => false,
            ]);

            DB::commit();

            if ($pengguna && $kode_lisensi) {
                $this->sendEmail($pengguna, $permohonan, $kode_lisensi, $tgl_mulai, $tgl_expired);
            }

            $this->info('Processed: ' . $permohonan->midtrans_order_id);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[POLLING] DB error: ' . $e->getMessage());
        }
    }

    private function sendEmail($pengguna, $permohonan, $kode_lisensi, $tgl_mulai, $tgl_expired)
    {
        try {
            $isiEmail = "Pembayaran BERHASIL!\n\n" .
                "Kode Lisensi: {$kode_lisensi}\n" .
                "Masa aktif: " . $tgl_mulai->format('d/m/Y') . " s/d " . $tgl_expired->format('d/m/Y') . "\n\n" .
                "Login: " . url('/login') . "\n" .
                "Email: {$pengguna->email}\n";

            Mail::raw($isiEmail, function ($message) use ($pengguna, $permohonan) {
                $message->to($pengguna->email)
                    ->subject('✅ Pembayaran Berhasil | ' . $permohonan->nama_sekolah);
            });
        } catch (\Exception $e) {
            Log::error('[POLLING] Email failed: ' . $e->getMessage());
        }
    }
}