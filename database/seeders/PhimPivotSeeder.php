<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhimPivotSeeder extends Seeder
{
    public function run()
    {
        // Nối Phim 1 (Oppenheimer) với Đạo diễn 1 (Nolan), Thể loại 2 (Khoa học viễn tưởng), Diễn viên 1 (Cillian)
        DB::table('phim_dao_dien')->insert([['id_phim' => 1, 'id_dao_dien' => 1]]);
        DB::table('phim_the_loai')->insert([['id_phim' => 1, 'id_the_loai' => 2]]);
        DB::table('phim_dien_vien')->insert([['id_phim' => 1, 'id_dien_vien' => 1]]);

        // Nối Phim 2 (Mai) với Đạo diễn 3 (Trấn Thành), Thể loại 4 (Tình cảm), Diễn viên 2, 3
        DB::table('phim_dao_dien')->insert([['id_phim' => 2, 'id_dao_dien' => 3]]);
        DB::table('phim_the_loai')->insert([['id_phim' => 2, 'id_the_loai' => 4]]);
        DB::table('phim_dien_vien')->insert([
            ['id_phim' => 2, 'id_dien_vien' => 2],
            ['id_phim' => 2, 'id_dien_vien' => 3],
        ]);
    }
}