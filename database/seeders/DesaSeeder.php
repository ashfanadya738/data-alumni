<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesaSeeder extends Seeder
{
    public function run(): void
{
    $file = database_path('seeders/indoregion/villages.csv');

    if (!file_exists($file) || !is_readable($file)) {
        $this->command->error("File villages.csv tidak ditemukan!");
        return;
    }

    if (($handle = fopen($file, 'r')) !== false) {
        $header = fgetcsv($handle); // skip header
        $batch = [];
        $batchSize = 1000; // insert tiap 1000 baris

        while (($row = fgetcsv($handle)) !== false) {
            $batch[] = [
                'desaID' => $row[0],
                'kecamatanID' => $row[1],
                'nama_desa' => $row[2],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) === $batchSize) {
                DB::table('desa')->insert($batch);
                $batch = []; // reset batch
            }
        }

        // insert sisa baris terakhir
        if (!empty($batch)) {
            DB::table('desa')->insert($batch);
        }

        fclose($handle);
    }

    $this->command->info("Desa berhasil di-seed!");
}

}