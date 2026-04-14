<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table      = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $incrementing  = true;
    protected $keyType    = 'int';

    const SUPERADMIN         = 'superadmin';
    const ADMIN_SMP          = 'admin_smp';
    const GURU_SMP           = 'guru_smp';
    const ADMIN_SEKOLAH_LUAR = 'admin_sekolah_luar';
    const ALUMNI             = 'alumni';

    protected $fillable = [
        'nama_pengguna',
        'email',
        'kata_sandi',
        'jenis_pengguna',
        'id_sekolah',
        'id_alumni',
        'verification_code',
        'email_verified_at',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    // ── Fix auth()->id() ──────────────────────────────────────────────
    public function getAuthIdentifierName(): string
    {
        return 'id_pengguna';
    }

    public function getAuthIdentifier(): mixed
    {
        return $this->id_pengguna;
    }

    // ── Auth: pakai kolom kata_sandi ──────────────────────────────────
    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    // ── Mutator: auto-bcrypt saat isi kata_sandi ──────────────────────
    public function setKataSandiAttribute(string $value): void
    {
        $this->attributes['kata_sandi'] = bcrypt($value);
    }

    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    public function isVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }

    // ── Relasi ────────────────────────────────────────────────────────
    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'id_alumni', 'id_alumni');
    }

    // Di Pengguna.php — tambah di bagian relasi
public function aiLangganan()
{
    return $this->hasOne(AiLangganan::class, 'id_pengguna', 'id_pengguna')
                ->latest('id_ai_langganan');
}
} 