<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-landeuh.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="@yield('meta_description', 'Reservasi Penginapan & Kegiatan Landeuh Village Riverside.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reservasi - Landeuh Village Riverside')</title>
    <link rel="preload" href="{{ asset('fonts/instrument-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'], str_contains(public_path(), 'public_html') ? '' : 'build')
    @stack('styles')
</head>
<body class="bg-[#F8EDD8] font-sans text-gray-800 antialiased w-full min-h-screen">
    <main>
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
