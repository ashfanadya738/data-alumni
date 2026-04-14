<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\UniqueConstraintViolationException;
use App\Models\PermohonanSekolah;
use App\Models\Pengguna;
use App\Models\LisensiSekolah;
use App\Models\Sekolah;
use App\Notifications\PermohonanSekolahMasuk;

class PermohonanSekolahController extends Controller
{
    // =========================================================
    // HELPER — generate kode permohonan aman dari race condition
    // =========================================================
    private function generateKodePermohonan(): string
    {
        $tahun = now()->year;
        $last  = PermohonanSekolah::whereYear('created_at', $tahun)
                    ->lockForUpdate()
                    ->max('kode_permohonan');

        $lastNum = $last ? (int) substr($last, -5) : 0;
        return 'PS-' . $tahun . '-' . str_pad($lastNum + 1, 5, '0', STR_PAD_LEFT);
    }

    // =========================================================
    // HELPER — insert sekolah dari data permohonan
    // =========================================================
    private function buatSekolahDariPermohonan(PermohonanSekolah $permohonan, ?int $createdBy = null): Sekolah
    {
        return Sekolah::create([
            'npsn_sekolah'    => 'NPSN-' . $permohonan->id_permohonan . '-' . time(),
            'nama_sekolah'    => $permohonan->nama_sekolah,
            'jenjang_sekolah' => $permohonan->jenjang_sekolah ?? 'SMP',
            'provinsiID'      => $permohonan->provinsiID,
            'kabupatenID'     => $permohonan->kabupatenID,
            'kecamatanID'     => $permohonan->kecamatanID,
            'desaID'          => $permohonan->desaID,
            'telepon_sekolah' => $permohonan->no_kontak,
            'status_sekolah'  => 'NEGERI',
            'created_by'      => $createdBy,
        ]);
    }

    // =========================================================
    // HELPER — build HTML email template
    // =========================================================
    private function buildEmailHtml(string $title, string $subtitle, string $badgeColor, array $rows, string $bodyExtra = ''): string
    {
        $rowsHtml = '';
        foreach ($rows as $label => $value) {
            $rowsHtml .= "
            <tr>
                <td style=\"padding:10px 16px;font-size:13px;color:#6B7280;border-bottom:1px solid #F3F4F6;white-space:nowrap;\">{$label}</td>
                <td style=\"padding:10px 16px;font-size:13px;font-weight:600;color:#111827;border-bottom:1px solid #F3F4F6;\">{$value}</td>
            </tr>";
        }

        return "<!DOCTYPE html>
<html lang='id'>
<head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'></head>
<body style='margin:0;padding:0;background:#F3F4F6;font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#F3F4F6;padding:32px 16px;'>
    <tr><td align='center'>
      <table width='100%' cellpadding='0' cellspacing='0' style='max-width:560px;'>

        <tr>
          <td align='center' style='padding-bottom:20px;'>
            <div style='display:inline-flex;align-items:center;gap:8px;'>
              <div style='width:36px;height:36px;background:#1B3F8B;border-radius:9px;display:inline-block;text-align:center;line-height:36px;font-size:18px;'>🎓</div>
              <span style='font-size:18px;font-weight:700;color:#1B3F8B;vertical-align:middle;'>SiAlum</span>
            </div>
          </td>
        </tr>

        <tr>
          <td style='background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.07);'>

            <div style='background:{$badgeColor};padding:28px 32px;text-align:center;'>
              <div style='font-size:32px;margin-bottom:10px;'>{$subtitle}</div>
              <h1 style='margin:0;font-size:20px;font-weight:700;color:#ffffff;'>{$title}</h1>
            </div>

            <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;'>
              {$rowsHtml}
            </table>

            " . ($bodyExtra ? "<div style='padding:20px 24px;'>{$bodyExtra}</div>" : '') . "

            <div style='padding:20px 24px;border-top:1px solid #F3F4F6;text-align:center;'>
              <p style='margin:0;font-size:12px;color:#9CA3AF;'>Email ini dikirim otomatis oleh sistem SiAlum.<br>Jangan balas email ini.</p>
            </div>

          </td>
        </tr>

        <tr>
          <td align='center' style='padding-top:20px;'>
            <p style='font-size:11px;color:#9CA3AF;margin:0;'>© " . now()->year . " SiAlum — Sistem Informasi Alumni</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";
    }

    public function create()
    {
        $provinsi = DB::table('provinsi')->get();
        return view('permohonan_sekolah.create', compact('provinsi'));
    }

    public function index()
    {
        $permohonan = DB::table('permohonan_sekolah')
            ->orderBy('created_at', 'desc')
            ->get();

        $provinsi = DB::table('provinsi')
            ->orderBy('nama_provinsi')
            ->get();

        return view('permohonan_sekolah.index', compact('permohonan', 'provinsi'));
    }

    public function show($id)
    {
        $permohonan = PermohonanSekolah::findOrFail($id);
        return view('permohonan_sekolah.show', compact('permohonan'));
    }

    // =========================================================
    // STORE — simpan permohonan sekolah TRIAL + buat akun admin
    // =========================================================
    public function store(Request $request)
    {
        $request->validate([
            'nama_sekolah'  => 'required|string|max:150',
            'provinsiID'    => 'required',
            'kabupatenID'   => 'required',
            'email_kontak'  => 'required|email|unique:permohonan_sekolah,email_kontak',
            'no_kontak'     => 'required|unique:permohonan_sekolah,no_kontak',
            'nama_admin'    => 'required|string|max:150',
            'email_admin'   => 'required|email|unique:pengguna,email',
            'password'      => 'required|string|min:8|confirmed',
        ], [
            'email_kontak.unique' => 'Email sekolah ini sudah terdaftar.',
            'email_admin.unique'  => 'Email admin ini sudah digunakan, silakan gunakan email lain.',
            'no_kontak.unique'    => 'Nomor kontak ini sudah terdaftar.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'password.min'        => 'Password minimal 8 karakter.',
        ]);

        $maxRetry   = 3;
        $attempt    = 0;
        $permohonan = null;

        while ($attempt < $maxRetry) {
            DB::beginTransaction();
            try {
                $kode = $this->generateKodePermohonan();

                $permohonan = PermohonanSekolah::create([
                    'kode_permohonan'    => $kode,
                    'tanggal_permohonan' => now(),
                    'nama_sekolah'       => $request->nama_sekolah,
                    'jenjang_sekolah'    => $request->jenjang_sekolah,
                    'provinsiID'         => $request->provinsiID,
                    'kabupatenID'        => $request->kabupatenID,
                    'kecamatanID'        => $request->kecamatanID,
                    'desaID'             => $request->desaID,
                    'email_kontak'       => $request->email_kontak,
                    'no_kontak'          => $request->no_kontak,
                    'status_permohonan'  => 'pending',
                    'tipe_daftar'        => 'trial',
                ]);

                $pengguna = Pengguna::create([
                    'nama_pengguna'     => $request->nama_admin,
                    'email'             => $request->email_admin,
                    'kata_sandi'        => $request->password,
                    'jenis_pengguna'    => 'admin_sekolah_luar',
                    'email_verified_at' => null,
                ]);

                $permohonan->update(['id_pengguna' => $pengguna->id_pengguna]);

                $superadmins = Pengguna::where('jenis_pengguna', Pengguna::SUPERADMIN)->get();
                foreach ($superadmins as $admin) {
                    $admin->notify(new PermohonanSekolahMasuk($permohonan));
                }

                DB::commit();
                break;

            } catch (UniqueConstraintViolationException $e) {
                DB::rollBack();
                $attempt++;
                if ($attempt >= $maxRetry) {
                    Log::error('[STORE TRIAL] Duplicate kode setelah ' . $maxRetry . ' percobaan: ' . $e->getMessage());
                    return back()->withErrors(['general' => 'Terjadi konflik data, silakan coba lagi.']);
                }

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('[STORE TRIAL] Error: ' . $e->getMessage());
                throw $e;
            }
        }

        return back()->with('success', 'Permohonan berhasil dikirim! Kami akan menghubungi Anda melalui email setelah diverifikasi.');
    }

    // =========================================================
    // GET SNAP TOKEN PUBLIC — untuk pendaftaran + langganan
    // =========================================================
    public function getSnapTokenPublic(Request $request)
    {
        $request->validate([
            'nama_sekolah'    => 'required|string|max:150',
            'provinsiID'      => 'required',
            'kabupatenID'     => 'required',
            'email_kontak'    => 'required|email|unique:permohonan_sekolah,email_kontak',
            'no_kontak'       => 'required|unique:permohonan_sekolah,no_kontak',
            'nama_admin'      => 'required|string|max:150',
            'email_admin'     => 'required|email|unique:pengguna,email',
            'password'        => 'required|string|min:8|confirmed',
            'paket_langganan' => 'required|in:bulanan,tiga_bulan,enam_bulan,tahunan',
        ]);

        $hargaPaket = [
            'bulanan'    => 50000,
            'tiga_bulan' => 135000,
            'enam_bulan' => 240000,
            'tahunan'    => 450000,
        ];
        $durasiPaket = [
            'bulanan'    => 30,
            'tiga_bulan' => 90,
            'enam_bulan' => 180,
            'tahunan'    => 365,
        ];
        $namaLabel = [
            'bulanan'    => '1 Bulan',
            'tiga_bulan' => '3 Bulan',
            'enam_bulan' => '6 Bulan',
            'tahunan'    => '12 Bulan',
        ];

        $paket  = $request->paket_langganan;
        $harga  = $hargaPaket[$paket];
        $durasi = $durasiPaket[$paket];

        $orderId  = null;
        $maxRetry = 3;
        $attempt  = 0;

        while ($attempt < $maxRetry) {
            DB::beginTransaction();
            try {
                $kode = $this->generateKodePermohonan();

                $permohonan = PermohonanSekolah::create([
                    'kode_permohonan'    => $kode,
                    'tanggal_permohonan' => now(),
                    'nama_sekolah'       => $request->nama_sekolah,
                    'jenjang_sekolah'    => $request->jenjang_sekolah,
                    'provinsiID'         => $request->provinsiID,
                    'kabupatenID'        => $request->kabupatenID,
                    'kecamatanID'        => $request->kecamatanID,
                    'desaID'             => $request->desaID,
                    'email_kontak'       => $request->email_kontak,
                    'no_kontak'          => $request->no_kontak,
                    'status_permohonan'  => 'pending_payment',
                    'tipe_daftar'        => 'langganan',
                    'paket_langganan'    => $paket,
                    'durasi_hari'        => $durasi,
                    'harga_langganan'    => $harga,
                ]);

                $pengguna = Pengguna::create([
                    'nama_pengguna'     => $request->nama_admin,
                    'email'             => $request->email_admin,
                    'kata_sandi'        => $request->password,
                    'jenis_pengguna'    => 'admin_sekolah_luar',
                    'email_verified_at' => null,
                ]);

                $orderId = 'SIALUM-REG-' . strtoupper(Str::random(8)) . '-' . time();
                $permohonan->update([
                    'id_pengguna'       => $pengguna->id_pengguna,
                    'midtrans_order_id' => $orderId,
                ]);

                DB::commit();
                break;

            } catch (UniqueConstraintViolationException $e) {
                DB::rollBack();
                $attempt++;
                if ($attempt >= $maxRetry) {
                    Log::error('[SNAP TOKEN PUBLIC] Duplicate kode setelah ' . $maxRetry . ' percobaan: ' . $e->getMessage());
                    return response()->json(['message' => 'Terjadi konflik data, silakan coba lagi.'], 500);
                }

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('[SNAP TOKEN PUBLIC] Error: ' . $e->getMessage());
                return response()->json(['message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
            }
        }

        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $harga,
            ],
            'customer_details' => [
                'first_name' => $request->nama_admin,
                'email'      => $request->email_admin,
                'phone'      => $request->no_kontak,
            ],
            'item_details' => [[
                'id'       => $paket,
                'price'    => $harga,
                'quantity' => 1,
                'name'     => 'SiAlum - Langganan ' . $namaLabel[$paket],
            ]],
            'callbacks' => [
                'finish' => url('/permohonan-sekolah/sukses'),
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
            ]);
        } catch (\Exception $e) {
            Log::error('[SNAP TOKEN PUBLIC] Midtrans error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal membuat token pembayaran: ' . $e->getMessage()], 500);
        }
    }

    // =========================================================
    // MIDTRANS WEBHOOK
    // =========================================================
    public function midtransWebhook(Request $request)
    {
        Log::info('[WEBHOOK] Raw request received', $request->all());

        $orderId = $request->input('order_id');
        $status  = $request->input('transaction_status');
        $type    = $request->input('payment_type');
        $fraud   = $request->input('fraud_status');

        Log::info('[WEBHOOK] Parsed notification', [
            'order_id' => $orderId,
            'status'   => $status,
            'type'     => $type,
            'fraud'    => $fraud,
        ]);

        if (!$orderId || !$status) {
            Log::warning('[WEBHOOK] Missing order_id or transaction_status');
            return response('OK', 200);
        }

        $permohonan = PermohonanSekolah::where('midtrans_order_id', $orderId)->first();
        if (!$permohonan) {
            Log::warning('[WEBHOOK] Order ID not found: ' . $orderId);
            return response('OK', 200);
        }

        $bayarBerhasil = false;
        if ($status == 'settlement') {
            $bayarBerhasil = true;
        } elseif ($status == 'capture') {
            $bayarBerhasil = ($fraud == 'accept' || $fraud == 'challenge');
        }

        Log::info('[WEBHOOK] Payment success status: ' . ($bayarBerhasil ? 'YES' : 'NO'));

        if ($bayarBerhasil && $permohonan->status_permohonan === 'pending_payment') {
            Log::info('[WEBHOOK] Processing successful payment for order ' . $orderId);

            $kode_lisensi = null;
            $tgl_mulai    = null;
            $tgl_expired  = null;
            $pengguna     = null;

            DB::beginTransaction();
            try {
                $permohonan->update(['status_permohonan' => 'disetujui']);

                $pengguna = Pengguna::find($permohonan->id_pengguna);
                if ($pengguna) {
                    $pengguna->update(['email_verified_at' => now()]);

                    $sekolah = $this->buatSekolahDariPermohonan($permohonan, null);
                    $pengguna->update(['id_sekolah' => $sekolah->id_sekolah]);

                    Log::info('[WEBHOOK] Sekolah dibuat id=' . $sekolah->id_sekolah . ' untuk pengguna id=' . $pengguna->id_pengguna);
                }

                $kode_lisensi = LisensiSekolah::generateKode();
                $tgl_mulai    = now();
                $tgl_expired  = now()->addDays($permohonan->durasi_hari ?? 30);

                LisensiSekolah::create([
                    'id_pengguna'      => $permohonan->id_pengguna,
                    'kode_lisensi'     => $kode_lisensi,
                    'tipe_lisensi'     => 'berbayar',
                    'tanggal_mulai'    => $tgl_mulai,
                    'tanggal_expired'  => $tgl_expired,
                    'status_lisensi'   => 'aktif',
                    'sudah_diaktivasi' => false,
                    'aktivasi_at'      => null,
                    'created_by'       => null,
                ]);

                DB::commit();
                Log::info('[WEBHOOK] Database updated successfully for order ' . $orderId);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('[WEBHOOK] DB error for order ' . $orderId . ': ' . $e->getMessage());
                return response('OK', 200);
            }

            if ($pengguna && $kode_lisensi) {
                $namaLabel = [
                    'bulanan'    => '1 Bulan',
                    'tiga_bulan' => '3 Bulan',
                    'enam_bulan' => '6 Bulan',
                    'tahunan'    => '12 Bulan',
                ];
                $paketNama = $namaLabel[$permohonan->paket_langganan] ?? $permohonan->paket_langganan;

                // ── HTML Email: Pembayaran Berhasil ──────────────────────
                $loginUrl   = url('/login');
                $bodyExtra  = "
                    <div style='background:#EEF2FB;border:1px solid #BFDBFE;border-radius:12px;padding:16px 18px;margin-bottom:16px;'>
                        <p style='margin:0 0 6px;font-size:12px;font-weight:700;color:#1B3F8B;text-transform:uppercase;letter-spacing:.05em;'>Login Sekarang</p>
                        <a href='{$loginUrl}' style='display:inline-block;background:#1B3F8B;color:#fff;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;'>
                            Masuk ke SiAlum →
                        </a>
                    </div>
                    <p style='font-size:12px;color:#6B7280;margin:0;'>
                        Data sekolah Anda sudah tersimpan. Lengkapi profil sekolah (NPSN, status, dll) setelah login di menu <strong>Data Sekolah</strong>.
                    </p>";

                $html = $this->buildEmailHtml(
                    'Pembayaran Berhasil — Akun Aktif!',
                    '🎉',
                    '#1B3F8B',
                    [
                        'Nama Sekolah'      => e($permohonan->nama_sekolah),
                        'Email Login'       => e($pengguna->email),
                        'Password'          => 'Password yang Anda buat saat mendaftar',
                        'Kode Lisensi'      => "<span style='font-family:ui-monospace,monospace;font-weight:700;color:#1B3F8B;'>{$kode_lisensi}</span>",
                        'Paket'             => e($paketNama),
                        'Tanggal Mulai'     => $tgl_mulai->format('d/m/Y'),
                        'Tanggal Expired'   => $tgl_expired->format('d/m/Y'),
                    ],
                    $bodyExtra
                );

                try {
                    Mail::html($html, function ($message) use ($pengguna, $permohonan) {
                        $message->to($pengguna->email)
                                ->subject('✅ Pembayaran Berhasil — Akun Aktif | ' . $permohonan->nama_sekolah);
                    });
                    Log::info('[WEBHOOK] Email sent to ' . $pengguna->email);
                } catch (\Exception $e) {
                    Log::error('[WEBHOOK] Email failed to ' . $pengguna->email . ': ' . $e->getMessage());
                }

                try {
                    $superadmins = Pengguna::where('jenis_pengguna', Pengguna::SUPERADMIN)->get();
                    foreach ($superadmins as $admin) {
                        $admin->notify(new PermohonanSekolahMasuk($permohonan));
                    }
                } catch (\Exception $e) {
                    Log::error('[WEBHOOK] Superadmin notification failed: ' . $e->getMessage());
                }
            }

        } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
            Log::info('[WEBHOOK] Payment failed/canceled for order ' . $orderId . ', status: ' . $status);
            DB::beginTransaction();
            try {
                $permohonan->update(['status_permohonan' => 'payment_' . $status]);
                $pengguna = Pengguna::find($permohonan->id_pengguna);
                if ($pengguna && is_null($pengguna->email_verified_at)) {
                    $pengguna->delete();
                    Log::info('[WEBHOOK] Deleted inactive user ' . $pengguna->email);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('[WEBHOOK] Failed to update failed payment status: ' . $e->getMessage());
            }
        } else {
            Log::info('[WEBHOOK] Unhandled status or already processed: ' . $status);
        }

        return response('OK', 200);
    }

    // =========================================================
    // SUKSES — redirect setelah pembayaran
    // =========================================================
    public function sukses(Request $request)
    {
        $orderId = $request->query('order_id');
        $status  = $request->query('status', 'langganan');
        return view('permohonan_sekolah.sukses', compact('orderId', 'status'));
    }

    // =========================================================
    // APPROVE — trial: buat sekolah + lisensi + hubungkan pengguna
    // =========================================================
    public function approve($id)
    {
        $permohonan = PermohonanSekolah::findOrFail($id);

        if ($permohonan->status_permohonan !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan sudah diproses sebelumnya',
            ], 422);
        }

        if (!$permohonan->id_pengguna) {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan ini tidak memiliki akun pengguna. Hapus dan minta sekolah daftar ulang.',
            ], 422);
        }

        $pengguna = Pengguna::find($permohonan->id_pengguna);
        if (!$pengguna) {
            return response()->json([
                'success' => false,
                'message' => 'Akun pengguna id=' . $permohonan->id_pengguna . ' tidak ditemukan di tabel pengguna.',
            ], 422);
        }

        $kode_lisensi = null;
        $tgl_mulai    = null;
        $tgl_expired  = null;

        DB::beginTransaction();
        try {
            $permohonan->update([
                'status_permohonan' => 'disetujui',
                'updated_by'        => auth()->id(),
            ]);

            $pengguna->update(['email_verified_at' => now()]);

            $sekolah = $this->buatSekolahDariPermohonan($permohonan, auth()->id());
            $pengguna->update(['id_sekolah' => $sekolah->id_sekolah]);

            Log::info('[APPROVE] Sekolah dibuat id=' . $sekolah->id_sekolah . ' untuk pengguna id=' . $pengguna->id_pengguna);

            $kode_lisensi = LisensiSekolah::generateKode();
            $tgl_mulai    = now();
            $tgl_expired  = now()->addDays(30);

            LisensiSekolah::create([
                'id_pengguna'      => $pengguna->id_pengguna,
                'kode_lisensi'     => $kode_lisensi,
                'tipe_lisensi'     => 'trial',
                'tanggal_mulai'    => $tgl_mulai,
                'tanggal_expired'  => $tgl_expired,
                'status_lisensi'   => 'aktif',
                'sudah_diaktivasi' => true,
                'aktivasi_at'      => now(),
                'created_by'       => auth()->id(),
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[APPROVE] DB error permohonan #' . $id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

        $emailTujuan = $pengguna->email;
        $emailSent   = false;
        $emailError  = null;

        try {
            // ── HTML Email: Trial Disetujui ──────────────────────────────
            $loginUrl  = url('/login');
            $bodyExtra = "
                <div style='background:#EEF2FB;border:1px solid #BFDBFE;border-radius:12px;padding:16px 18px;margin-bottom:16px;'>
                    <p style='margin:0 0 6px;font-size:12px;font-weight:700;color:#1B3F8B;text-transform:uppercase;letter-spacing:.05em;'>Login Sekarang</p>
                    <a href='{$loginUrl}' style='display:inline-block;background:#1B3F8B;color:#fff;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;'>
                        Masuk ke SiAlum →
                    </a>
                </div>
                <p style='font-size:12px;color:#6B7280;margin:0;'>
                    Data sekolah Anda sudah tersimpan. Lengkapi profil sekolah (NPSN, status, dll) setelah login di menu <strong>Data Sekolah</strong>.
                </p>";

            $html = $this->buildEmailHtml(
                'Permohonan Disetujui — Akun Aktif!',
                '✅',
                '#065F46',
                [
                    'Nama Sekolah'    => e($permohonan->nama_sekolah),
                    'Email Login'     => e($emailTujuan),
                    'Password'        => 'Password yang Anda buat saat mendaftar',
                    'Kode Lisensi'    => "<span style='font-family:ui-monospace,monospace;font-weight:700;color:#1B3F8B;'>{$kode_lisensi}</span>",
                    'Tipe'            => 'Trial (30 Hari Gratis)',
                    'Tanggal Mulai'   => $tgl_mulai->format('d/m/Y'),
                    'Tanggal Expired' => $tgl_expired->format('d/m/Y'),
                ],
                $bodyExtra
            );

            Mail::html($html, function ($message) use ($emailTujuan, $permohonan) {
                $message->to($emailTujuan)
                        ->subject('✅ Permohonan Disetujui — Akun Aktif | ' . $permohonan->nama_sekolah);
            });

            $emailSent = true;

        } catch (\Exception $e) {
            $emailError = $e->getMessage();
            Log::error('[APPROVE] Email gagal ke ' . $emailTujuan . ' — ' . $emailError);
        }

        return response()->json([
            'success'      => true,
            'email_sent'   => $emailSent,
            'email_tujuan' => $emailTujuan,
            'message'      => $emailSent
                ? 'Permohonan disetujui, sekolah dibuat, akun diaktifkan, dan email terkirim ke ' . $emailTujuan
                : 'Permohonan disetujui dan akun diaktifkan, tapi email GAGAL. Error: ' . $emailError,
        ]);
    }

    // =========================================================
    // REJECT — tolak + hapus akun admin yang masih pending
    // =========================================================
    public function reject(Request $request, $id)
    {
        $permohonan = PermohonanSekolah::findOrFail($id);

        if ($permohonan->status_permohonan !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Permohonan sudah diproses sebelumnya',
            ], 422);
        }

        $alasan  = $request->input('alasan', 'Tidak memenuhi persyaratan');
        $catatan = $request->input('catatan', '');

        $pengguna    = $permohonan->id_pengguna ? Pengguna::find($permohonan->id_pengguna) : null;
        $emailTujuan = $pengguna ? $pengguna->email : $permohonan->email_kontak;

        DB::beginTransaction();
        try {
            $permohonan->update([
                'status_permohonan' => 'ditolak',
                'updated_by'        => auth()->id(),
            ]);

            if ($pengguna && is_null($pengguna->email_verified_at)) {
                $pengguna->delete();
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[REJECT] DB error permohonan #' . $id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

        try {
            // ── HTML Email: Permohonan Ditolak ───────────────────────────
            $daftarUrl     = url('/permohonan-sekolah/daftar');
            $catatanHtml   = $catatan
                ? "<div style='background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:12px 14px;margin-top:12px;font-size:12px;color:#92400E;'><strong>Catatan Tambahan:</strong><br>{$catatan}</div>"
                : '';
            $bodyExtra = "
                <div style='background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:14px 16px;margin-bottom:12px;'>
                    <p style='margin:0 0 4px;font-size:12px;font-weight:700;color:#991B1B;'>Alasan Penolakan:</p>
                    <p style='margin:0;font-size:13px;color:#7F1D1D;'>{$alasan}</p>
                </div>
                {$catatanHtml}
                <div style='margin-top:16px;'>
                    <a href='{$daftarUrl}' style='display:inline-block;background:#1B3F8B;color:#fff;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;'>
                        Daftar Ulang →
                    </a>
                </div>";

            $html = $this->buildEmailHtml(
                'Permohonan Tidak Dapat Disetujui',
                '❌',
                '#991B1B',
                [
                    'Nama Sekolah'    => e($permohonan->nama_sekolah),
                    'Kode Permohonan' => e($permohonan->kode_permohonan),
                ],
                $bodyExtra
            );

            Mail::html($html, fn($m) =>
                $m->to($emailTujuan)
                  ->subject('❌ Permohonan Ditolak | ' . $permohonan->nama_sekolah)
            );

        } catch (\Exception $e) {
            Log::error('[REJECT] Email gagal ke ' . $emailTujuan . ' — ' . $e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Permohonan berhasil ditolak']);
    }

    // ==============================
    // AJAX WILAYAH
    // ==============================
    public function getKabupaten($provinsiID)
    {
        return response()->json(DB::table('kabupaten')->where('provinsiID', $provinsiID)->get());
    }

    public function getKecamatan($kabupatenID)
    {
        return response()->json(DB::table('kecamatan')->where('kabupatenID', $kabupatenID)->get());
    }

    public function getDesa($kecamatanID)
    {
        return response()->json(DB::table('desa')->where('kecamatanID', $kecamatanID)->get());
    }
}