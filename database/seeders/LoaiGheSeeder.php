<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoaiGheSeeder extends Seeder
{
    public function run()
    {
        DB::table('loai_ghe')->insert([
            ['ten_loai' => 'Thường', 'phu_thu' => 0],
            ['ten_loai' => 'VIP', 'phu_thu' => 15000],
            ['ten_loai' => 'Ghế Đôi', 'phu_thu' => 30000],
        ]);
    }
}