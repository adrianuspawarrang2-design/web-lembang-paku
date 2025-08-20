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

    <!-- Struktur Pemerintahan -->
<section class="py-24 px-4 pt-20 bg-cyan-900">
    <h2 class="text-3xl font-bold mb-8 text-center text-white">Struktur Pemerintahan</h2>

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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $structure->nama }}</h3>
                            <p class="text-gray-700">{{ $structure->jabatan }}</p>
                            <p class="text-gray-600 job-wrapper mt-2">
                                <span class="short">{{ \Illuminate\Support\Str::limit($structure->deskripsi, 12) }}</span>
                                <span class="full" style="display: none;">{{ $structure->deskripsi }}</span>
                                <a href="#" class="read-toggle text-blue-600 hover:underline ml-1 text-sm">Read more</a>
                            </p>
                            <div class="mt-2">
                                <a href="{{ route('government_structure.detail', $structure->id) }}" class="text-sm text-blue-600 hover:underline">Lihat Sub Anggota</a>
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
                <div class="shadow-lg bg-gray-50 rounded-lg p-8 flex flex-col items-center justify-center hover:shadow-xl transition-shadow duration-300">
                    @if ($structure->foto)
                        <img src="{{ asset('storage/' . $structure->foto) }}" alt="Photo"
                            class="w-48 h-48 rounded-full mb-6 object-cover">
                    @endif
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $structure->nama }}</h3>
                        <p class="text-gray-700">{{ $structure->jabatan }}</p>
                        <p class="text-gray-600 job-wrapper mt-2">
                            <span class="short">{{ \Illuminate\Support\Str::limit($structure->deskripsi, 12) }}</span>
                            <span class="full" style="display: none;">{{ $structure->deskripsi }}</span>
                            <a href="#" class="read-toggle text-blue-600 hover:underline ml-1 text-sm">Read more</a>
                        </p>
                        <div class="mt-2">
                            <a href="{{ route('government_structure.detail', $structure->id) }}" class="text-sm text-blue-600 hover:underline">Lihat Sub Anggota</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

    <script>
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
