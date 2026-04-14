<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = [
            [
                'nama_pengguna' => 'superadmin',
                'email'         => 'superadmin@gmail.com',
                'kata_sandi'    => Hash::make('12345678'),
                'jenis_pengguna'=> 'superadmin',
                'id_sekolah'    => null,
                'created_by'    => null,
                'updated_by'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_pengguna' => 'admin_smp_1',
                'email'         => 'admin@gmail.com',
                'kata_sandi'    => Hash::make('87654321'),
                'jenis_pengguna'=> 'admin_smp',
                'id_sekolah'    => null,
                'created_by'    => null,
                'updated_by'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_pengguna' => 'guru_smp_1',
                'email'         => 'guru.smp1@example.com',
                'kata_sandi'    => Hash::make('password'),
                'jenis_pengguna'=> 'guru_smp',
                'id_sekolah'    => null,
                'created_by'    => null,
                'updated_by'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_pengguna' => 'admin_luar_1',
                'email'         => 'admin.luar1@example.com',
                'kata_sandi'    => Hash::make('password'),
                'jenis_pengguna'=> 'admin_sekolah_luar',
                'id_sekolah'    => null,
                'created_by'    => null,
                'updated_by'    => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ];

        foreach ($pengguna as $data) {
            DB::table('pengguna')->updateOrInsert(
                ['email' => $data['email']], // cek berdasarkan email
                $data
            );
        }
    }
}