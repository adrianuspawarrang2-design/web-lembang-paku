<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Lembang Paku</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-50 min-h-screen">
    @include('layouts.navigation')

    <section class="py-12 px-4 pt-20">
        <h2 class="text-3xl font-bold mb-8 text-center">Galeri Kegiatan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($galleries as $gallery)
                <div class="bg-white dark:bg-gray-800 rounded overflow-hidden shadow-md">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $gallery->gambar) }}" alt="{{ $gallery->judul }}" class="w-full h-64 object-cover">
                        <div class="absolute bottom-0 right-0 bg-black bg-opacity-60 text-white text-xs px-2 py-1 m-2 rounded">
                            {{ $gallery->tanggal_acara }}
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="font-bold text-lg mb-1">{{ $gallery->judul }}</p>
                        <p class="text-sm">{{ $gallery->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</body>
</html>
