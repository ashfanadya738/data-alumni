<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table      = 'alumni';
    protected $primaryKey = 'id_alumni';

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'agama',    
        'tempat_lahir',
        'tanggal_lahir',
        'alamat_domisili',
        'no_telp',
        'email',
        'angkatan',
        'tahun_lulus',
        'foto',
        'id_orangtua',
        // jenjang selanjutnya
        'jenjang_selanjutnya',
        'nama_sekolah_lanjut',
        'nama_universitas',
        'jurusan',
        'nama_perusahaan',
        'posisi_kerja',
        'jenis_usaha',
        // audit
        'created_by',
        'updated_by',
    ];

    // ── Relasi ────────────────────────────────────────────────────────

    public function orangTua()
    {
        return $this->belongsTo(OrangTua::class, 'id_orangtua', 'id_orangtua');
    }

    /**
     * User yang membuat data alumni (admin sekolah / superadmin)
     */
    public function createdBy()
    {
        return $this->belongsTo(Pengguna::class, 'created_by', 'id_pengguna');
    }

    /**
     * User yang terakhir update
     * ⚠️  Dulu pakai User::class — SALAH. Sekarang pakai Pengguna::class
     */
    public function updatedBy()
    {
        return $this->belongsTo(Pengguna::class, 'updated_by', 'id_pengguna');
    }

    /**
     * Akun login alumni (dari tabel pengguna)
     * alumni.id_alumni → pengguna.id_alumni
     */
    public function pengguna()
    {
        return $this->hasOne(Pengguna::class, 'id_alumni', 'id_alumni');
    }

    // ── Accessors ─────────────────────────────────────────────────────

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}