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

    <!-- Navbar -->
    @include('layouts.navigation')

    <!-- Hero Section -->
    <section class="relative h-[600px] flex items-center justify-center">
        <div class="relative w-full h-full overflow-hidden">
            <div class="slider-container">
                <div class="slider">
                    @if (empty($heroImages))
                        <p class="text-center py-12 text-gray-500">Gambar belum dimuat.</p>
                    @else
                        @foreach ($heroImages as $index => $image)
                            <div
                                class="slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000 ease-in-out">
                                <img src="{{ asset('storage/' . $image) }}" 
                                    alt="Lembang Paku {{ $index + 1 }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center z-0">
                    <div class="container relative z-10 text-center px-4">
                        <h1 class="text-xl md:text-5xl font-bold mb-6 text-white animate-fade-in-down">Selamat Datang di
                            Lembang
                            Paku</h1>
                        <p class="text-xl text-white mb-8 animate-fade-in-up">Tempat di mana tradisi dan inovasi bertemu
                            untuk masa depan yang lebih baik</p>
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('service.index') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-all duration-300 hover:scale-105">Layanan
                                Masyarakat</a>
                            <a href="{{ route('gallery') }}"
                                class="border-2 border-white hover:bg-white hover:text-gray-900 text-white font-bold py-2 px-6 rounded-lg transition-all duration-300 hover:scale-105">Kunjungi
                                Galeri</a>
                        </div>
                    </div>
                </div>
                <div class="slider-controls absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-8 z-10">
                    <button onclick="previousSlide()"
                        class="slider-button p-2 rounded-full bg-white/50 hover:bg-white transition-colors backdrop-blur-sm">
                        <svg class="w -4 h-4 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <div class="slider-pagination flex space-x-2">
                        @foreach ($heroImages as $index => $image)
                            <button onclick="gotoSlide({{ $index }})"
                                class="w-3 h-3 mt-2.5 rounded-full bg-white/50 border border-gray-300 hover:bg-white hover:border-white transition-colors"></button>
                        @endforeach
                    </div>
                    <button onclick="nextSlide()"
                        class="slider-button p-2 rounded-full bg-white/50 hover:bg-white transition-colors backdrop-blur-sm">
                        <svg class="w-4 h-4 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Profil Section -->
    <section class="py-16 bg-gray-100 dark:bg-gray-800">
        <div class="container mx-auto px-4 lg:px-20">
            <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-gray-50 mb-6">
                Profil Lembang Paku
            </h2>

            {{-- Sejarah --}}
            <div
                class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-8 mb-8">
                <div class="flex items-center justify-center mb-6">
                    <h3 class="ml-4 text-2xl font-semibold text-gray-800 dark:text-gray-100">
                        Sejarah
                    </h3>
                </div>
                @isset($profile->sejarah)
                    @php
                        $fullHistory = $profile->sejarah;
                        $limitHist = 300;

                        $partHist = mb_substr($fullHistory, 0, $limitHist, 'UTF-8');
                        $lastHist = mb_strrpos($partHist, ' ', 0, 'UTF-8');
                        $truncHist =
                            $lastHist !== false ? mb_substr($partHist, 0, $lastHist, 'UTF-8') : rtrim($partHist);
                        $moreHist = ltrim(mb_substr($fullHistory, mb_strlen($truncHist, 'UTF-8'), null, 'UTF-8'));
                    @endphp

                    <p id="history-text" class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify">
                        {!! nl2br(e($truncHist)) !!}
                        <span id="history-dots">…</span>
                        <span id="history-more" style="display:none;">
                            {!! nl2br(e($moreHist)) !!}
                        </span>
                        @if (mb_strlen($fullHistory, 'UTF-8') > mb_strlen($truncHist, 'UTF-8'))
                            <a href="javascript:void(0)" id="history-readmore"
                                class="inline-block text-blue-500 hover:underline">
                                Read more
                            </a>
                        @endif
                    </p>
                @endisset
            </div>

            {{-- Visi & Misi Grid --}}
            <div class="grid gap-8 md:grid-cols-2 mb-12">
                {{-- Visi --}}
                <div
                    class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-8">
                    <div class="flex items-center mb-6">
                        <div class="bg-green-500 rounded-full p-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-2xl font-semibold text-gray-800 dark:text-gray-100">
                            Visi
                        </h3>
                    </div>

                    @isset($profile->visi)
                        @php
                            $full = $profile->visi;
                            $lim = 200;
                            $part = mb_substr($full, 0, $lim, 'UTF-8');
                            $last = mb_strrpos($part, ' ', 0, 'UTF-8');
                            $trunc = $last !== false ? mb_substr($part, 0, $last, 'UTF-8') : rtrim($part);
                            $more = ltrim(mb_substr($full, mb_strlen($trunc, 'UTF-8'), null, 'UTF-8'));
                        @endphp

                        <p id="vision-text" class="text-gray-700 leading-relaxed text-justify">
                            {!! nl2br(e($trunc)) !!}
                            <span id="vision-dots">…</span>
                            <span id="vision-more" style="display:none;">
                                {!! nl2br(e($more)) !!}
                            </span>
                            @if (mb_strlen($full, 'UTF-8') > mb_strlen($trunc, 'UTF-8'))
                                <a href="javascript:void(0)" id="vision-readmore"
                                    class="inline-block text-blue-500 hover:underline">
                                    Read more
                                </a>
                            @endif
                        </p>
                    @endisset
                </div>

                {{-- Misi --}}
                <div
                    class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-8">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-500 rounded-full p-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <circle cx="12" cy="12" r="10" stroke-width="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2 2" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-2xl font-semibold text-gray-800 dark:text-gray-100">
                            Misi
                        </h3>
                    </div>

                    @isset($profile->misi)
                        @php
                            $full = $profile->misi;
                            $lim = 200;
                            $part = mb_substr($full, 0, $lim, 'UTF-8');
                            $last = mb_strrpos($part, ' ', 0, 'UTF-8');
                            $trunc = $last !== false ? mb_substr($part, 0, $last, 'UTF-8') : rtrim($part);
                            $more = ltrim(mb_substr($full, mb_strlen($trunc, 'UTF-8'), null, 'UTF-8'));
                        @endphp

                        <p id="mission-text" class="text-gray-700 leading-relaxed text-justify">
                            {!! nl2br(e($trunc)) !!}
                            <span id="mission-dots">…</span>
                            <span id="mission-more" style="display:none;">
                                {!! nl2br(e($more)) !!}
                            </span>
                            @if (mb_strlen($full, 'UTF-8') > mb_strlen($trunc, 'UTF-8'))
                                <a href="javascript:void(0)" id="mission-readmore"
                                    class="inline-block text-blue-500 hover:underline">
                                    Read more
                                </a>
                            @endif
                        </p>
                    @endisset
                </div>
            </div>

            {{-- Stat Cards --}}
            <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-3">
                {{-- Dusun --}}
                <div
                    class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 text-center">
                    <div class="text-red-500 mb-3">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-medium text-gray-800 dark:text-gray-100">Jumlah Dusun</h4>
                    <p class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $jumlahDusun }}</p>
                </div>

                {{-- Penduduk --}}
                <div
                    class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 text-center">
                    <div class="text-yellow-500 mb-3">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-medium text-red-800 dark:text-red-700">Total Jumlah Penduduk</h4>
                    <p class="mt-2 text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $jumlahPenduduk }}</p>
                </div>

                {{-- KK --}}
                <div
                    class="bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 p-6 text-center">
                    <div class="text-green-500 mb-3">
                        <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-medium text-gray-800 dark:text-gray-100">Kepala Keluarga</h4>
                    <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">{{ $jumlahKk }}</p>
                </div>
            </div>
        </div>
    </section>


      <!-- Struktur Pemerintahan -->
<section class="py-24 px-4 pt-20 bg-white">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-900">Struktur Pemerintahan</h2>

    @php
        $groupedStructures = $structures->groupBy('posisi');
    @endphp

    <!-- Layout Desktop -->
    <div class="hidden md:block">
        @foreach ($groupedStructures as $posisi => $group)
            <div class="flex flex-col md:flex-row justify-center items-center md:space-x-4 space-y-4 md:space-y-0 mb-4">
                @foreach ($group as $structure)
                    <div class="w-full md:max-w-[220px] md:w-auto shadow-lg bg-gray-200 flex flex-col items-center justify-center p-4 rounded-md transition-transform transform hover:scale-105">
                        @if ($structure->foto)
                            <img src="{{ asset('storage/' . $structure->foto) }}" alt="Photo"
                                class="w-48 h-48 rounded-full mb-6 object-cover">
                        @endif
                        <div class="text-center">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $structure->nama }}</h3>
                            <p class="text-gray-700 dark:text-gray-300">{{ $structure->jabatan }}</p>
                            <p class="text-gray-600 job-wrapper mt-2">
                                <span class="short">{{ \Illuminate\Support\Str::limit($structure->deskripsi, 12) }}</span>
                                <span class="full" style="display: none;">{{ $structure->deskripsi }}</span>
                                <a href="#" class="read-toggle text-blue-600 hover:underline ml-1 text-sm">Read more</a>
                            </p>
                            <div class="mt-2">
                                <a href="{{ route('government_structure.detail', $structure->id) }}"
                                    class="text-sm text-blue-600 hover:underline">Lihat Sub Anggota</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <!-- Layout Mobile -->
    <div class="md:hidden">
        <div class="grid grid-cols-1 gap-4">
            @foreach ($structures as $structure)
                <div class="shadow-lg bg-gray-50 dark:bg-gray-800 rounded-lg p-8 flex flex-col items-center justify-center hover:shadow-xl transition-shadow duration-300">
                    @if ($structure->foto)
                        <img src="{{ asset('storage/' . $structure->foto) }}" alt="Photo"
                            class="w-48 h-48 rounded-full mb-6 object-cover">
                    @endif
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $structure->nama }}</h3>
                        <p class="text-gray-700 dark:text-gray-300">{{ $structure->jabatan }}</p>
                        <p class="text-gray-600 job-wrapper mt-2">
                            <span class="short">{{ \Illuminate\Support\Str::limit($structure->deskripsi, 12) }}</span>
                            <span class="full" style="display: none;">{{ $structure->deskripsi }}</span>
                            <a href="#" class="read-toggle text-blue-600 hover:underline ml-1 text-sm">Read more</a>
                        </p>
                        <div class="mt-2">
                            <a href="{{ route('government_structure.detail', $structure->id) }}"
                                class="text-sm text-blue-600 hover:underline">Lihat Sub Anggota</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

    <!-- informasi lembang-->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-8 text-center">Informasi Lembang Paku</h2>
    
        <div id="activities-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($activities as $activity)
                <div
                    class="group relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <!-- Thumbnail -->
                    <div class="relative h-48 overflow-hidden">
                        @if ($activity->gambar)
                            <img src="{{ asset('storage/' . $activity->gambar) }}" alt="{{ $activity->judul }}"
                                class="w-full h-full object-cover transform transition duration-500 group-hover:scale-105">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-r from-blue-100 to-cyan-100 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-4xl text-blue-400 opacity-75"></i>
                            </div>
                        @endif
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                            <div class="flex items-center text-white">
                                <i class="fas fa-calendar-day mr-2 text-sm"></i>
                                <span class="text-sm font-medium">
                                    {{ $activity->formatted_start_date }}
                                    @if ($activity->tanggal_selesai)
                                        - {{ $activity->formatted_end_date }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
    
                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-3 line-clamp-2">
                            {{ $activity->judul }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3 leading-relaxed">
                            {{ $activity->deskripsi }}
                        </p>
    
                        <div class="flex items-center justify-between">
                            <a href="{{ route('activities.show', $activity->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-transparent border-2 border-blue-600 text-blue-600 rounded-lg 
                                    hover:bg-blue-600 hover:text-white transition-colors duration-300
                                    dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-700">
                                <span class="text-sm font-semibold">Selengkapnya</span>
                                <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                            <div class="flex items-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-clock mr-2 text-sm"></i>
                                <span class="text-xs">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($activities->hasMorePages())
            <div class="mt-8 text-center">
                <button onclick="loadMoreActivities()"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors duration-300">
                    Muat Lebih Banyak
                </button>
            </div>
        @endif
    </section>
    
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-8 text-center">Program dan Strategi Pembangunan</h2>
        <div id="programs-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($programs as $program)
                <div
                    class="group relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <!-- Thumbnail -->
                    <div class="relative h-48 overflow-hidden">
                        @if ($program->gambar)
                            <img src="{{ asset('storage/' . $program->gambar) }}" alt="{{ $program->judul }}"
                                class="w-full h-full object-cover transform transition duration-500 group-hover:scale-105">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-r from-blue-100 to-cyan-100 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-4xl text-blue-400 opacity-75"></i>
                            </div>
                        @endif
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                            <div class="flex items-center text-white">
                                <i class="fas fa-calendar-day mr-2 text-sm"></i>
                                <span class="text-sm font-medium">
                                    {{ $program->formatted_start_date }}
                                    @if ($program->tanggal_selesai)
                                        - {{ $program->formatted_end_date }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-3 line-clamp-2">
                            {{ $program->judul }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3 leading-relaxed">
                            {{ $program->deskripsi }}
                        </p>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('activities.show', $program->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-transparent border-2 border-blue-600 text-blue-600 rounded-lg 
                          hover:bg-blue-600 hover:text-white transition-colors duration-300
                          dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-700">
                                <span class="text-sm font-semibold">Selengkapnya</span>
                                <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                            <div class="flex items-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-clock mr-2 text-sm"></i>
                                <span class="text-xs">{{ $program->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($programs->hasMorePages())
            <div class="mt-8 text-center">
                <button onclick="loadMorePrograms()"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors duration-300">
                    Muat Lebih Banyak
                </button>
            </div>
        @endif
    </section>

    <!-- Galeri -->
    {{-- <section class="py-12 px-4">
        <h2 class="text-3xl font-bold mb-8 text-center">Galeri Kegiatan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($galleries as $gallery)
                <div class="h-80 w-auto relative overflow-hidden group">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform transform group-hover:scale-110"
                        style="background-image: url('{{ asset('storage/' . $gallery->gambar) }}')"></div>
                    <div class="relative z-10 p-4 bg-black bg-opacity-50 text-white">
                        <p class="font-bold">{{ $gallery->title }}</p>
                        <p>{{ $gallery->description }}</p>
                        <p>{{ $gallery->event_date }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</body> --}}

    <section class="py-12 px-8 pt-20">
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
        <br>
       <center> <a href="/galleries" class="bg-sky-500 hover:bg-sky-600 text-white text-sm px-3 py-1 rounded text-center mt-4">Lihat Semua</a></center>
    </section>
</body>

</html>

<script>
    const tabHistory = document.getElementById('tab-history');
    const tabVision = document.getElementById('tab-vision');
    const tabMission = document.getElementById('tab-mission');
    const historyContent = document.getElementById('history-content');
    const visionContent = document.getElementById('vision-content');
    const missionContent = document.getElementById('mission-content');

    function showTab(tab) {
        tab.content.classList.remove('hidden');
        Object.values(tabs).forEach(t => {
            if (t !== tab) {
                t.content.classList.add('hidden');
            }
            t.button.classList.remove('bg-blue-600', 'text-white');
            t.button.classList.add('bg-gray-200', 'dark:bg-gray-700', 'text-gray-800', 'dark:text-gray-200');
        });
        tab.button.classList.add('bg-blue-600', 'text-white');
    }

    const tabs = {
        history: {
            button: tabHistory,
            content: historyContent
        },
        vision: {
            button: tabVision,
            content: visionContent
        },
        mission: {
            button: tabMission,
            content: missionContent
        }
    };

    Object.values(tabs).forEach(tab => {
        tab.button.addEventListener('click', () => {
            showTab(tab);
        });
    });

    showTab(tabs.history);
</script>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
    const paginationButtons = document.querySelectorAll('.slider-pagination button');

    function showSlide(n) {
        slides.forEach(slide => slide.classList.remove('block', 'opacity-100'));
        paginationButtons.forEach(button => button.classList.remove('bg-white', 'border-white'));

        const current = slides[n];
        current.classList.add('block', 'opacity-100');

        const paginationButton = paginationButtons[n];
        paginationButton.classList.add('bg-white', 'border-white');
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    function previousSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(currentSlide);
    }

    function gotoSlide(index) {
        currentSlide = index;
        showSlide(index);
    }

    if (totalSlides > 0) {
        showSlide(0);
        setInterval(nextSlide, 5000);
    }
</script>

<script>
    let activityPage = 1;
    const activitiesContainer = document.getElementById('activities-container');

    function loadMoreActivities() {
        activityPage++;

        fetch(`/load-more-activities?page=${activityPage}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    alert('Tidak ada aktivitas lebih banyak untuk ditampilkan.');
                    return;
                }

                data.forEach(activity => {
                    const activityHTML = `
                    <div class="group relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
                        <!-- Thumbnail -->
                        <div class="relative h-48 overflow-hidden">
                            ${activity.gambar ? 
                                `<img src="/storage/${activity.gambar}" alt="${activity.judul}" class="w-full h-full object-cover transform transition duration-500 group-hover:scale-105">` :
                                `<div class="w-full h-full bg-gradient-to-r from-blue-100 to-cyan-100 flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-4xl text-blue-400 opacity-75"></i>
                                </div>`
                            }
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                                <div class="flex items-center text-white">
                                    <i class="fas fa-calendar-day mr-2 text-sm"></i>
                                    <span class="text-sm font-medium">
                                        ${activity.formatted_start_date}
                                        ${activity.formatted_end_date ? ` - ${activity.formatted_end_date}` : ''}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-3 line-clamp-2">
                                ${activity.judul}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3 leading-relaxed">
                                ${activity.deskripsi}
                            </p>

                            <div class="flex items-center justify-between">
                                <a href="/activities/${activity.id}"
                                    class="inline-flex items-center px-4 py-2 bg-transparent border-2 border-blue-600 text-blue-600 rounded-lg 
                                      hover:bg-blue-600 hover:text-white transition-colors duration-300
                                      dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-700">
                                    <span class="text-sm font-semibold">Selengkapnya</span>
                                    <i class="fas fa-arrow-right ml-2 text-sm"></i>
                                </a>
                                <div class="flex items-center text-gray-400 dark:text-gray-500">
                                    <i class="fas fa-clock mr-2 text-sm"></i>
                                    <span class="text-xs">${activity.created_at}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                    activitiesContainer.insertAdjacentHTML('beforeend', activityHTML);
                });

                if (data.length < 3) {
                    document.querySelector('button[onclick="loadMoreActivities()"]').style.display = 'none';
                }
            });
    }
</script>

<script>
    let programPage = 1;
    const programsContainer = document.getElementById('programs-container');

    function loadMorePrograms() {
        programPage++;

        fetch(`/load-more-programs?page=${programPage}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    alert('Tidak ada program dan strategi lebih banyak untuk ditampilkan.');
                    return;
                }

                data.forEach(program => {
                    const programHTML = `
                    <div class="group relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden">
                        <!-- Thumbnail -->
                        <div class="relative h-48 overflow-hidden">
                            ${program.gambar ? 
                                `<img src="/storage/${program.gambar}" alt="${program.judul}" class="w-full h-full object-cover transform transition duration-500 group-hover:scale-105">` :
                                `<div class="w-full h-full bg-gradient-to-r from-blue-100 to-cyan-100 flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-4xl text-blue-400 opacity-75"></i>
                                </div>`
                            }
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                                <div class="flex items-center text-white">
                                    <i class="fas fa-calendar-day mr-2 text-sm"></i>
                                    <span class="text-sm font-medium">
                                        ${program.formatted_start_date}
                                        ${program.formatted_end_date ? ` - ${program.formatted_end_date}` : ''}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-3 line-clamp-2">
                                ${program.judul}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-3 leading-relaxed">
                                ${program.deskripsi}
                            </p>

                            <div class="flex items-center justify-between">
                                <a href="/programs/${program.id}"
                                    class="inline-flex items-center px-4 py-2 bg-transparent border-2 border-blue-600 text-blue-600 rounded-lg 
                                      hover:bg-blue-600 hover:text-white transition-colors duration-300
                                      dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-700">
                                    <span class="text-sm font-semibold">Selengkapnya</span>
                                    <i class="fas fa-arrow-right ml-2 text-sm"></i>
                                </a>
                                <div class="flex items-center text-gray-400 dark:text-gray-500">
                                    <i class="fas fa-clock mr-2 text-sm"></i>
                                    <span class="text-xs">${program.created_at}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                    programsContainer.insertAdjacentHTML('beforeend', programHTML);
                });

                if (data.length < 3) {
                    document.querySelector('button[onclick="loadMorePrograms()"]').style.display = 'none';
                }
            });
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        ['history', 'vision', 'mission'].forEach(section => {
            const dots = document.getElementById(`${section}-dots`);
            const more = document.getElementById(`${section}-more`);
            const btn = document.getElementById(`${section}-readmore`);

            if (!btn) return;
            btn.addEventListener('click', () => {
                const showing = dots.style.display !== 'none';
                dots.style.display = showing ? 'none' : 'inline';
                more.style.display = showing ? 'inline' : 'none';
                btn.textContent = showing ? 'Read less' : 'Read more';
            });
        });
    });
</script>

<<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.read-toggle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const wrapper = this.closest('.job-wrapper');
                const shortTxt = wrapper.querySelector('.short');
                const fullTxt  = wrapper.querySelector('.full');

                if (fullTxt.style.display === 'none') {
                    fullTxt.style.display = 'inline';
                    shortTxt.style.display = 'none';
                    this.textContent = 'Read less';
                } else {
                    fullTxt.style.display = 'none';
                    shortTxt.style.display = 'inline';
                    this.textContent = 'Read more';
                }
            });
        });
    });
</script>

</body>

</html>
