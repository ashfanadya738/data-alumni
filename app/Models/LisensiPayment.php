<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LisensiPayment extends Model
{
    protected $table = 'lisensi_payments';

    protected $fillable = [
        'sekolah_id', 'lisensi_id', 'kode_invoice',
        'tipe_paket', 'durasi_hari', 'nominal',
        'status_payment', 'bukti_transfer',
        'catatan_sekolah', 'catatan_admin',
        'dikonfirmasi_at', 'dikonfirmasi_oleh',
    ];

    protected $casts = [
        'dikonfirmasi_at' => 'datetime',
        'nominal'         => 'decimal:2',
    ];

    // ── Relations ───────────────────────────────────────────────────────────────

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function lisensi(): BelongsTo
    {
        return $this->belongsTo(Lisensi::class);
    }

    public function dikonfirmasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    // ── Static Helpers ──────────────────────────────────────────────────────────

    public static function generateInvoice(): string
    {
        $tahun = date('Y');
        $bulan = date('m');
        $last  = self::whereYear('created_at', $tahun)->max('id') ?? 0;
        return 'INV-' . $tahun . $bulan . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getNominalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status_payment) {
            'pending'     => 'warning',
            'konfirmasi'  => 'info',
            'lunas'       => 'success',
            'ditolak'     => 'danger',
            default       => 'secondary',
        };
    }
}