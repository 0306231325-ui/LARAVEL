<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run()
    {
        // Tắt kiểm tra khóa ngoại để truncate nếu cần
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('banners')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('banners')->insert([
            [
                'tieu_de'       => 'Violet Evergarden: Hồi Ức Không Quên',
                'duong_dan_anh' => 'banners/violet_evergarden_banner.jpg',
                'link_lien_ket' => '#', // Có thể để link phim hoặc '#'
                'thu_tu'        => 1,
                'trang_thai'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'tieu_de'       => 'Chainsaw Man: The Movie - Reze-hen',
                'duong_dan_anh' => 'banners/chainsaw_man_banner.jpg',
                'link_lien_ket' => '#',
                'thu_tu'        => 2,
                'trang_thai'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'tieu_de'       => 'Lời Nguyền Thư Viện Mikura',
                'duong_dan_anh' => 'banners/mikura_banner.jpg',
                'link_lien_ket' => '#',
                'thu_tu'        => 3,
                'trang_thai'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'tieu_de'       => 'Tho oi: Pháo',
                'duong_dan_anh' => 'banners/tho_oi.jpg',
                'link_lien_ket' => '#',
                'thu_tu'        => 4,
                'trang_thai'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'tieu_de'       => 'Động Vật Dễ Thương',
                'duong_dan_anh' => 'banners/phim_hai.jpg',
                'link_lien_ket' => '#',
                'thu_tu'        => 5,
                'trang_thai'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}