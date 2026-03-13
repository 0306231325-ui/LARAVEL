<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Cao Thắng Cinema - Trải Nghiệm Điện Ảnh Đỉnh Cao')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/banner.css') }}">

<style>
    body { background-color: #111; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .bg-black { background-color: #000 !important; }
    .text-main { color: #ff8c00 !important; } /* Màu cam chuẩn Galaxy */
    .bg-main { background-color: #ff8c00 !important; color: #000 !important; }
    .btn-main { background-color: #ff8c00; color: #fff; font-weight: bold; border: none; }
    .btn-main:hover { background-color: #e07b00; color: #fff; }
    
    /* Hiệu ứng Hover Card Phim giống CGV */
    .movie-card { position: relative; overflow: hidden; border-radius: 8px; }
    .movie-card img { transition: transform 0.5s ease; width: 100%; height: 400px; object-fit: cover; }
    .movie-card:hover img { transform: scale(1.1); }
    .movie-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.7); opacity: 0; transition: opacity 0.3s ease;
        display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 10px;
    }
    .movie-card:hover .movie-overlay { opacity: 1; }
</style>
@stack('styles')