<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KabupatenSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/indoregion/regencies.csv');

        if (!file_exists($file) || !is_readable($file)) {
            $this->command->error("File regencies.csv tidak ditemukan!");
            return;
        }

        $data = [];
        if (($handle = fopen($file, 'r')) !== false) {
            fgetcsv($handle); // skip header
            while (($row = fgetcsv($handle)) !== false) {
                $data[] = [
                    'kabupatenID' => $row[0],
                    'provinsiID' => $row[1],
                    'nama_kabupaten' => $row[2],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            fclose($handle);
        }

        DB::table('kabupaten')->insert($data);
        $this->command->info("Kabupaten berhasil di-seed!");
    }
}