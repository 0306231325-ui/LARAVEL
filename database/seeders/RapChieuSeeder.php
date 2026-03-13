<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RapChieuSeeder extends Seeder
{
    public function run()
    {
        DB::table('rap_chieu')->insert([
            [
                'id_tinh_thanh' => 1, // Thuộc TP.HCM
                'ten_rap' => 'Galaxy Nguyễn Du',
                'dia_chi' => '116 Nguyễn Du, Quận 1, TP.HCM'
            ]
        ]);
    }
}