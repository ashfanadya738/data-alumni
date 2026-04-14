<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class LisensiSekolah extends Model
{
    use HasFactory;

    protected $table      = 'lisensi_sekolah';
    protected $primaryKey = 'id_lisensi';

    protected $fillable = [
        'id_pengguna',
        'kode_lisensi',
        'tipe_lisensi',
        'tanggal_mulai',
        'tanggal_expired',
        'status_lisensi',
        'sudah_diaktivasi',
        'aktivasi_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_mulai'    => 'date',
        'tanggal_expired'  => 'date',
        'sudah_diaktivasi' => 'boolean',
        'aktivasi_at'      => 'datetime',
    ];

    // =============================================
    // RELATIONSHIPS
    // =============================================

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // =============================================
    // HELPERS
    // =============================================

    public function isAktif(): bool
    {
        return $this->status_lisensi === 'aktif'
            && $this->tanggal_expired->isFuture();
    }

    public function sisaHari(): int
    {
        return max(0, now()->diffInDays($this->tanggal_expired, false));
    }

    public function cekDanUpdateStatus(): void
    {
        if ($this->status_lisensi === 'aktif' && $this->tanggal_expired->isPast()) {
            $this->update(['status_lisensi' => 'expired']);
        }
    }

    // =============================================
    // SCOPES
    // =============================================

    public function scopeAktif($query)
    {
        return $query->where('status_lisensi', 'aktif')
                     ->where('tanggal_expired', '>=', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status_lisensi', 'expired')
                     ->orWhere('tanggal_expired', '<', now());
    }

    // =============================================
    // STATIC: Generate kode lisensi unik
    // =============================================

    public static function generateKode(): string
    {
        $tahun = now()->year;

        // Ambil nomor terakhir dari kode yang ada (format LIS-YYYY-XXXXX)
        $last = self::whereYear('created_at', $tahun)
                    ->lockForUpdate()
                    ->max('kode_lisensi');

        $lastNum = $last ? (int) substr($last, -5) : 0;
        $kode    = 'LIS-' . $tahun . '-' . str_pad($lastNum + 1, 5, '0', STR_PAD_LEFT);

        return $kode;
    }
}