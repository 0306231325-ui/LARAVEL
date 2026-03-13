<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DaoDienSeeder extends Seeder
{
    public function run()
    {
        DB::table('dao_dien')->insert([
            ['ten' => 'Christopher Nolan', 'avatar' => 'nolan.jpg'],
            ['ten' => 'Victor Vũ', 'avatar' => 'victor_vu.jpg'],
            ['ten' => 'Trấn Thành', 'avatar' => 'tran_thanh.jpg'],
        ]);
    }
}