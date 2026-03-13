<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComboSeeder extends Seeder
{
    public function run()
    {
        DB::table('combo')->insert([
            [
                'ten_combo' => 'Combo 1 Bắp 1 Nước',
                'mo_ta' => '1 Bắp lớn + 1 Nước ngọt lớn',
                'gia_ban' => 65000,
                'hinh_anh' => 'combo_1.jpg'
            ],
            [
                'ten_combo' => 'Combo Couple',
                'mo_ta' => '1 Bắp cực đại + 2 Nước ngọt lớn',
                'gia_ban' => 105000,
                'hinh_anh' => 'combo_2.jpg'
            ]
        ]);
    }
}