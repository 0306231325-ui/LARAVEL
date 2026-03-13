<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinhThanhSeeder extends Seeder
{
    public function run()
    {
        DB::table('tinh_thanh')->insert([
            ['ten_tinh' => 'TP. Hồ Chí Minh'],
            ['ten_tinh' => 'Hà Nội'],
        ]);
    }
}