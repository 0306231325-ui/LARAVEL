<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PhimSeeder extends Seeder
{
    public function run()
    {
        DB::table('phim')->insert([
            [
                'ten_phim' => 'Oppenheimer',
                'thoi_luong' => 180, // 3 tiếng
                'mo_ta' => 'Phim về cha đẻ bom nguyên tử.',
                'poster' => 'https://via.placeholder.com/300x450', // Lấy link ảnh giả tạm thời
                'ngay_khoi_chieu' => Carbon::now()->subDays(10)->toDateString(),
                'trang_thai' => 1 // Đang chiếu
            ],
            [
                'ten_phim' => 'Mai',
                'thoi_luong' => 131,
                'mo_ta' => 'Một bộ phim tâm lý tình cảm của Trấn Thành.',
                'poster' => 'https://via.placeholder.com/300x450',
                'ngay_khoi_chieu' => Carbon::now()->addDays(5)->toDateString(),
                'trang_thai' => 2 // Sắp chiếu
            ]
        ]);
    }
}