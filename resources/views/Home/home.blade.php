{{-- 1. Nếu bạn có file layout chung (header, footer), hãy kế thừa nó --}}
@extends('layouts.app') 

@section('content')
    <div class="home-page">
        
        {{-- 2. Gọi file Banner --}}
        @include('Home.partials.banner')

        
        {{-- 3. Gọi file Danh sách phim (Movie Tabs) --}}
        @include('Home.partials.movie_tabs')

        {{-- 4. Gọi file Khuyến mãi (Promotions) --}}
        @include('Home.partials.promotions')

        @include('Home.partials.intro')

    </div>
@endsection