<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin Rạp Phim',
                'email' => 'adminnguyen@gmail.com',
                'password' => Hash::make('@Thienphu2005'), 
                'phone' => '0328778433',
                'role' => 1, // Admin
            ],
            [
                'name' => 'Thu Nhap Chinh',
                'email' => 'khachquen@gmail.com',
                'password' => Hash::make('1234567894@'),
                'phone' => '033877652',
                'role' => 3, // Khách
            ]
        ]);
    }
}