<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GheSeeder extends Seeder
{
    public function run()
    {
        $danhSachGhe = [];
        $cacHang = ['A', 'B', 'C', 'D', 'E'];

        // BƯỚC 1: Lấy TẤT CẢ các ID phòng đang có thực tế trong Database
        // Hàm pluck('id') sẽ lấy ra một mảng các id: [1, 2, 3, 4, 5...]
        $danhSachPhong = DB::table('phong_chieu')->pluck('id');

        // Nếu lỡ chưa có phòng nào thì ngưng luôn, khỏi chạy lỗi
        if ($danhSachPhong->isEmpty()) {
            return;
        }

        // BƯỚC 2: Vòng lặp tự động co giãn theo số lượng phòng thực tế
        foreach ($danhSachPhong as $id_phong) {
            foreach ($cacHang as $hang) {
                // Xác định loại ghế
                $id_loai_ghe = 1; // Thường
                if ($hang == 'C' || $hang == 'D') $id_loai_ghe = 2; // VIP
                if ($hang == 'E') $id_loai_ghe = 3; // Đôi

                // Số lượng ghế linh hoạt (Ghế đôi to hơn nên chỉ xếp được 5 cái 1 hàng)
                $soLuong = ($hang == 'E') ? 5 : 10;

                for ($so = 1; $so <= $soLuong; $so++) {
                    $danhSachGhe[] = [
                        'id_phong' => $id_phong,
                        'id_loai_ghe' => $id_loai_ghe,
                        'hang' => $hang,
                        'so' => $so
                    ];
                }
            }
        }
        
        DB::table('ghe')->insert($danhSachGhe);
    }
}