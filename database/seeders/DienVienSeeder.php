<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DienVienSeeder extends Seeder
{
    public function run()
    {
        DB::table('dien_vien')->insert([
            ['ten' => 'Cillian Murphy', 'avatar' => 'cillian.jpg'],
            ['ten' => 'Phương Anh Đào', 'avatar' => 'phuong_anh_dao.jpg'],
            ['ten' => 'Tuấn Trần', 'avatar' => 'tuan_tran.jpg'],
        ]);
    }
}