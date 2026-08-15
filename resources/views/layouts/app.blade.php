{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portfolio - Raxiem' }}</title>

    {{-- Import CSS & JS Tailwind via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine JS CDN (Jaga-jaga kalau belum di-import di app.js) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-[#141414] antialiased selection:bg-[#141414] selection:text-white">

    {{-- Tempat render isi halaman --}}
    @yield('content')

</body>
</html>