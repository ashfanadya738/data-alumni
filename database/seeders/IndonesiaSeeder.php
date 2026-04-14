<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class IndonesiaSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        $path = base_path('vendor/laravolt/indonesia/database/sql');

        $files = [
            'provinces.sql',
            'cities.sql',
            'districts.sql',
            'villages.sql',
        ];

        foreach ($files as $file) {
            $sql = File::get($path . '/' . $file);
            DB::unprepared($sql);
        }
    }
}
