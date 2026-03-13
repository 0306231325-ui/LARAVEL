<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhongChieuSeeder extends Seeder
{
    public function run()
    {
        DB::table('phong_chieu')->insert([
            ['id_rap' => 1, 'ten_phong' => 'Phòng 1 (Standard)'],
            ['id_rap' => 1, 'ten_phong' => 'Phòng 2 (Standard)'],
            ['id_rap' => 1, 'ten_phong' => 'Phòng 3 (IMAX)'],
            ['id_rap' => 1, 'ten_phong' => 'Phòng 4 (Couple)'],
        ]);
    }
}