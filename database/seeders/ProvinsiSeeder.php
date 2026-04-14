<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinsiSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/indoregion/provinces.csv');

        if (!file_exists($file) || !is_readable($file)) {
            $this->command->error("File provinces.csv tidak ditemukan!");
            return;
        }

        $data = [];
        if (($handle = fopen($file, 'r')) !== false) {
            fgetcsv($handle); // skip header
            while (($row = fgetcsv($handle)) !== false) {
                $data[] = [
                    'provinsiID' => $row[0],       // id provinsi
                    'nama_provinsi' => $row[1],    // nama provinsi
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            fclose($handle);
        }

        DB::table('provinsi')->insert($data); // <== pastiin tabelnya 'provinsi'
        $this->command->info("Provinsi berhasil di-seed!");
    }
}