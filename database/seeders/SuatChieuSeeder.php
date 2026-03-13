<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuatChieuSeeder extends Seeder
{
    public function run()
    {
        // Dùng Carbon để tự động tạo giờ chiếu cho ngày mai, ngày mốt (tránh bị lỗi suất chiếu trong quá khứ)
        $ngayMai = Carbon::tomorrow()->format('Y-m-d');
        
        DB::table('suat_chieu')->insert([
            [
                'id_phim' => 1, // Oppenheimer
                'id_phong' => 3, // Chiếu rạp IMAX (Phòng 3)
                'thoi_gian_chieu' => $ngayMai . ' 19:00:00',
                'gia_ve_co_ban' => 100000 // 100k
            ],
            [
                'id_phim' => 2, // Mai
                'id_phong' => 1, // Chiếu rạp thường
                'thoi_gian_chieu' => $ngayMai . ' 20:30:00',
                'gia_ve_co_ban' => 80000 // 80k
            ]
        ]);
    }
}