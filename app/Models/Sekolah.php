<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    use HasFactory;

    protected $table = 'sekolah';
    protected $primaryKey = 'id_sekolah';

    protected $fillable = [
        'npsn_sekolah',
        'nama_sekolah',
        'jenjang_sekolah',
        'provinsiID',
        'kabupatenID',
        'kecamatanID',
        'desaID',
        'alamat_sekolah',        
        'status_sekolah',      
        'telepon_sekolah', 
         'kepala_sekolah',      // <-- TAMBAH INI
    'akreditasi',          // <-- TAMBAH INI
    'tahun_berdiri',     
        'logo_sekolah',
        'created_by',
        'updated_by',
    ];

    
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsiID', 'provinsiID');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupatenID', 'kabupatenID');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatanID', 'kecamatanID');
    }

    public function desa()
    {
        return $this->belongsTo(Desa::class, 'desaID', 'desaID');
    }
        public function alumni()
    {
        return $this->hasMany(Alumni::class, 'id_sekolah', 'id_sekolah');
    }

    // Di Sekolah.php — tambah di bagian relasi
public function aiLangganan()
{
    return $this->hasOne(AiLangganan::class, 'id_sekolah', 'id_sekolah')
                ->latest('id_ai_langganan');
}

}
