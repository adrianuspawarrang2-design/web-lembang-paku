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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-50 min-h-screen">
    @include('layouts.navigation')

    <!-- Aktivitas Terbaru -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-10">Informasi Lembang Paku</h2>
    
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($activities as $activity)
                    <div class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
                        <div class="relative">
                            @if ($activity->gambar)
                                <img src="{{ asset('storage/' . $activity->gambar) }}" alt="Gambar"
                                    class="w-full h-56 object-cover">
                            @else
                                <div class="w-full h-56 bg-gray-100 flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image text-4xl"></i>
                                </div>
                            @endif
    
                            <!-- Rentang tanggal -->
                            <div class="absolute top-2 left-2 bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">
                                {{ $activity->formatted_start_date }} @if($activity->tanggal_selesai)
                                    – {{ $activity->formatted_end_date }}
                                @endif
                            </div>
    
                            <!-- Tanggal publikasi -->
                            <div class="absolute bottom-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                {{ $activity->created_at->format('Y-m-d') }}
                            </div>
                        </div>
    
                        <div class="p-4">
                            <h3 class="text-lg font-semibold mb-2">
                                {{ $activity->judul }}
                            </h3>
                            <p class="text-sm text-gray-700 mb-4 line-clamp-2">
                                {{ $activity->deskripsi }}
                            </p>
                            <a href="{{ route('activities.show', $activity->id) }}"
                                class="inline-flex items-center text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded transition">
                                Lihat detail <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
</body>

</html>
