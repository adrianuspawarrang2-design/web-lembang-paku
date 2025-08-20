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

    <main class="pt-24 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sm:p-8">
                <h1 class="text-3xl font-bold mb-4">{{ $activity->judul }}</h1>

                <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-6">
                    <i class="fas fa-calendar-day mr-2"></i>
                    <span>{{ $activity->formatted_start_date }} @if ($activity->tanggal_selesai)
                            - {{ $activity->formatted_end_date }}
                        @endif
                    </span>
                </div>

                @if ($activity->gambar)
                    <div class="mb-8">
                        <img src="{{ asset('storage/' . $activity->gambar) }}" alt="Gambar Aktivitas"
                            class="w-full h-96 object-cover rounded-lg shadow-md">
                    </div>
                @endif

                <div class="prose dark:prose-invert max-w-none mb-8">
                    {!! nl2br(e($activity->deskripsi)) !!}
                </div>

                <div class="mt-8 border-t pt-6">
                    <h2 class="text-xl font-bold mb-4">Aktivitas Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($relatedActivities as $related)
                            <a href="{{ route('activities.show', $related->id) }}"
                                class="bg-white dark:bg-gray-700 rounded-lg p-4 shadow-md hover:shadow-lg transition-shadow">
                                <h3 class="font-semibold mb-2">{{ $related->judul }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                                    {{ $related->deskripsi }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
