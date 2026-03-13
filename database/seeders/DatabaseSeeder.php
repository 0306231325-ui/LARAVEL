<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // 1. Nhóm độc lập (Tạo trước)
            UserSeeder::class,
            TinhThanhSeeder::class,
            LoaiGheSeeder::class,
            DaoDienSeeder::class,
            DienVienSeeder::class,
            TheLoaiSeeder::class,
            PhimSeeder::class,
            BannerSeeder::class,
            ComboSeeder::class,

            // 2. Nhóm phụ thuộc (Có khóa ngoại)
            RapChieuSeeder::class,
            PhongChieuSeeder::class,
            GheSeeder::class, // Khúc này đẻ 200 ghế
            PhimPivotSeeder::class, // Nối phim với đạo diễn, diễn viên
            SuatChieuSeeder::class, // Cần Phim và Phòng chiếu
        ]);
    }
}