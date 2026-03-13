<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy banner có trạng thái = 1, sắp xếp theo thứ tự ưu tiên
        $banners = Banner::where('trang_thai', 1)
                         ->orderBy('thu_tu', 'asc')
                         ->get();

        // Sửa từ 'client.home' thành 'Home.home' (Lưu ý chữ H viết hoa nếu thư mục bạn viết hoa)
return view('Home.home', compact('banners')); 
        // Thay 'client.home' bằng đường dẫn file view của bạn
    }
}