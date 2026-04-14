<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        DB::disableQueryLog();

        // Provinces
        $prov = json_decode(File::get(database_path('json/provinces.json')), true);
        DB::table('provinces')->insert($prov);

        // Regencies
        foreach (File::files(database_path('json/regencies')) as $file) {
            DB::table('regencies')->insert(
                json_decode(File::get($file), true)
            );
        }

        // Districts
        foreach (File::files(database_path('json/districts')) as $file) {
            DB::table('districts')->insert(
                json_decode(File::get($file), true)
            );
        }

        // Villages
        foreach (File::files(database_path('json/villages')) as $file) {
            DB::table('villages')->insert(
                json_decode(File::get($file), true)
            );
        }
    }
}
