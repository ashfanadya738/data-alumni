<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiLangganan extends Model
{
    protected $table      = 'ai_langganan';
    protected $primaryKey = 'id_ai_langganan';

        protected $fillable = [
        'id_ai_langganan',
        'id_sekolah',
        'id_pengguna',
        'paket',
        'status',
        'order_id',
        'catatan_superadmin',
        'tanggal_mulai',
        'tanggal_expired',
        'diverifikasi_oleh',
        'diverifikasi_at',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_expired' => 'date',
        'diverifikasi_at' => 'datetime',
    ];

    // ── RELATIONS ────────────────────────────────────────────────────

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diverifikasi_oleh', 'id_pengguna');
    }

    // ── HELPERS ──────────────────────────────────────────────────────

    public function sisaHari(): int
    {
        if (!$this->tanggal_expired) return 0;
        $sisa = now()->startOfDay()->diffInDays($this->tanggal_expired->startOfDay(), false);
        return max(0, (int) $sisa);
    }

    public function totalHari(): int
    {
        if (!$this->tanggal_mulai || !$this->tanggal_expired) return 30;
        return (int) $this->tanggal_mulai->diffInDays($this->tanggal_expired);
    }

    public function persenSisa(): float
    {
        $total = $this->totalHari();
        if ($total === 0) return 0;
        return min(100, round(($this->sisaHari() / $total) * 100, 1));
    }

    public function isAktif(): bool
    {
        return in_array($this->status, ['trial', 'aktif'])
            && $this->tanggal_expired
            && $this->tanggal_expired->isFuture();
    }

    public function isWarning(): bool
    {
        return $this->isAktif() && $this->sisaHari() <= 10;
    }

    public function labelPaket(): string
    {
        return match($this->paket) {
            'trial'      => 'Trial (30 Hari)',
            'bulanan'    => 'Bulanan',
            'tiga_bulan' => '3 Bulan',
            'tahunan'    => 'Tahunan',
            default      => ucfirst($this->paket),
        };
    }

    public static function durasiHari(string $paket): int
    {
        return match($paket) {
            'trial'      => 30,
            'bulanan'    => 30,
            'tiga_bulan' => 90,
            'tahunan'    => 365,
            default      => 30,
        };
    }

    // ── SCOPES ───────────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['trial', 'aktif'])
                     ->where('tanggal_expired', '>=', now()->toDateString());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeExpired($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'expired')
              ->orWhere('tanggal_expired', '<', now()->toDateString());
        });
    }
}