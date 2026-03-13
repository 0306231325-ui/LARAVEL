<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheLoaiSeeder extends Seeder
{
    public function run()
    {
        DB::table('the_loai')->insert([
            ['ten_the_loai' => 'Hành động'],
            ['ten_the_loai' => 'Khoa học viễn tưởng'],
            ['ten_the_loai' => 'Kinh dị'],
            ['ten_the_loai' => 'Tình cảm'],
        ]);
    }
}