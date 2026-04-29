<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class KabkotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
            $json = File::get(database_path('data/kabkot.json'));
        $data = json_decode($json, true);

        $data = array_map(function ($item) {
            return [
                'id' => $item['id'],
                'name' => $item['name'],
                'provinsi_id' => $item['province_id'],
            ];
        }, $data);

        DB::table('kabkot')->insert($data);
    }
}
