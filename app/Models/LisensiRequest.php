<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LisensiRequest extends Model
{
    protected $table      = 'lisensi_request';
    protected $primaryKey = 'id_request';

    protected $fillable = [
        'id_lisensi', 'id_pengguna', 'tipe_request', 'no_hp_pemohon',
        'catatan_pemohon', 'status_request',
        'nominal_transfer', 'nama_bank', 'no_rekening', 'atas_nama',
        'batas_transfer', 'catatan_superadmin',
        'bukti_transfer', 'bukti_dikirim_at',
        'catatan_tolak_bukti', 'dikonfirmasi_oleh', 'dikonfirmasi_at',
    ];

    protected $casts = [
        'batas_transfer'   => 'date',
        'bukti_dikirim_at' => 'datetime',
        'dikonfirmasi_at'  => 'datetime',
    ];

    public function lisensi()
    {
        return $this->belongsTo(LisensiSekolah::class, 'id_lisensi', 'id_lisensi');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function labelStatus(): string
    {
        return match($this->status_request) {
            'pending'             => '⏳ Menunggu Review',
            'disetujui'           => '✅ Disetujui',
            'ditolak'             => '❌ Ditolak',
            'menunggu_pembayaran' => '💳 Menunggu Transfer',
            'bukti_dikirim'       => '📤 Bukti Dikirim',
            'bukti_ditolak'       => '⚠️ Bukti Ditolak',
            'lunas'               => '🎉 Lunas',
            default               => $this->status_request,
        };
    }
}