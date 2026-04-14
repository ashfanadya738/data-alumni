<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PermohonanSekolah extends Model
{
    use HasFactory;

    /**
     * Nama tabel (WAJIB karena tidak plural default)
     */
    protected $table = 'permohonan_sekolah';

    /**
     * Primary key default = id (sudah benar)
     */
    protected $primaryKey = 'id';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
    'kode_permohonan',
    'tanggal_permohonan',

    'nama_sekolah',
    'jenjang_sekolah',

    'provinsiID',
    'kabupatenID',
    'kecamatanID',
    'desaID',

    'email_kontak',
    'no_kontak',

    'status_permohonan',
    'catatan_admin',
    'id_pengguna',

    // Midtrans & langganan
    'midtrans_order_id',
    'tipe_daftar',
    'paket_langganan',
    'durasi_hari',
    'harga_langganan',

    'created_by',
    'updated_by',
];
    /**
     * Casting otomatis
     */
    protected $casts = [
        'tanggal_permohonan' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS (SIAP DIPAKAI)
    |--------------------------------------------------------------------------
    */

    // Pembuat permohonan
    public function creator()
    {
        return $this->belongsTo(Pengguna::class, 'created_by', 'id_pengguna');
    }

    // Admin yang update
    public function updater()
    {
        return $this->belongsTo(Pengguna::class, 'updated_by', 'id_pengguna');
    }

        public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
    /*
    |--------------------------------------------------------------------------
    | SCOPES (BIAR CLEAN QUERY)
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status_permohonan', 'pending');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_permohonan', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status_permohonan', 'ditolak');
    }
}