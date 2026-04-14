<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/indoregion/districts.csv');

        if (!file_exists($file) || !is_readable($file)) {
            $this->command->error("File districts.csv tidak ditemukan!");
            return;
        }

        $data = [];
        if (($handle = fopen($file, 'r')) !== false) {
            fgetcsv($handle); // skip header
            while (($row = fgetcsv($handle)) !== false) {
                $data[] = [
                    'kecamatanID' => $row[0],
                    'kabupatenID' => $row[1],
                    'nama_kecamatan' => $row[2],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            fclose($handle);
        }

        DB::table('kecamatan')->insert($data);
        $this->command->info("Kecamatan berhasil di-seed!");
    }
}