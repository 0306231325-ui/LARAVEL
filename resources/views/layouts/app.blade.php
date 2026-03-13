<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="d-flex flex-column min-vh-100">

    <header>
        @include('layouts.partials.topbar')
        @include('layouts.partials.navbar')
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.scripts')
    
</body>
</html>