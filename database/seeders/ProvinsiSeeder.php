<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProvinsiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('provinsi')->truncate();

        $json = File::get(database_path('data/provinsi.json'));
        $data = json_decode($json, true);

        DB::table('provinsi')->insert($data);
    }
}