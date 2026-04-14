<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tua';
    protected $primaryKey = 'id_orangtua';

    protected $fillable = [
        'nama_ayah',
        'pekerjaan_ayah',
        'no_hp_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_hp_ibu',
        'nama_wali',
        'hubungan_wali',
        'no_hp_wali',
        'alamat',
        'created_by',
        'updated_by',
    ];

    public function alumni()
    {
        return $this->hasMany(Alumni::class, 'id_orangtua', 'id_orangtua');
    }
}