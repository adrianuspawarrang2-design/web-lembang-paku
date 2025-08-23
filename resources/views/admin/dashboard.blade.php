<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        
        <div class="grid sm:grid-cols-1 md:grid-cols-3 gap-6 mb-6">

          
            {{-- Total Penduduk --}}
            <div class="bg-yellow-50 border-b-2 border-r-2 border-yellow-600 p-6 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-800 rounded-lg">
                        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800">Total Penduduk</p>
                        <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $jumlahPenduduk }}</p>
                    </div>
                </div>
            </div>

            {{-- Kepala Keluarga --}}
            <div class="bg-green-50 border-b-2 border-r-2 border-green-600 p-6 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-100 dark:bg-green-800 rounded-lg">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800">Kepala Keluarga</p>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $jumlahKk }}</p>
                    </div>
                </div>
            </div>

            {{-- Jumlah Penduduk Pindah --}}
            <div class="bg-blue-50 border-b-2 border-r-2 border-blue-600 p-6 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-800 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800">Jumlah Penduduk Pindah</p>
                        <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $jumlahPendudukPindah }}
                        </p>
                        <a href="{{ route('super_admin.resident_move') }}"
                            class="text-blue-600 hover:text-blue-800">Detail</a>
                    </div>
                </div>
            </div>

            {{-- Jumlah Penduduk Meninggal --}}
            <div class="bg-purple-50 border-b-2 border-r-2 border-purple-600 p-6 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-800 rounded-lg">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4l3-3m6 3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800">Jumlah Penduduk Meninggal</p>
                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                            {{ $jumlahPendudukMeninggal }}
                        </p>
                        <a href="{{ route('super_admin.resident_death') }}"
                            class="text-purple-600 hover:text-purple-800">Detail</a>
                    </div>
                </div>
            </div>
        </div>


        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="p-6">
                <h1 class="text-xl font-bold text-gray-800 mb-4">Data Induk Penduduk</h1>

                <!-- Container pencarian + tombol export -->
                <div class="flex justify-between items-center mb-4">
                    <!-- Form pencarian -->
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Cari..." value="{{ request('search') }}"
                                class="border border-gray-300 rounded-lg" style="padding-left: 35px;">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                        </div>
                        <button type="submit"
                            class="bg-blue-500 text-white rounded-lg px-4 py-2.5 ml-2 hover:bg-blue-600 transition">
                            Cari
                        </button>
                    </form>

                    <!-- Tombol Export PDF -->
                    <a href="{{ route('admin.export.penduduk') }}"
                        class="bg-blue-500 text-white rounded-lg px-4 py-2.5 hover:bg-red-600 transition">
                        Export PDF
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300">
                        <thead>
                            <tr class="bg-gray-200 text-gray-800 uppercase text-sm leading-normal">
                                <th class="border border-gray-300 text-left py-3 px-4">No</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Nama Lengkap</th>
                                <th class="border border-gray-300 text-left py-3 px-4">NIK</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Tempat Lahir</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Tanggal Lahir</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Jenis Kelamin</th>
                                <th class="border border-gray-300 text-left py-3 px-4">SHDK</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Agama</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Pendidikan</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Pekerjaan</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Nama Ayah</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Nama Ibu</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800 text-sm font-sm">
                            @php $noGroup = 1; @endphp
                            @foreach ($residents as $kk => $group) 
                                @php
                                    $firstResident = $group->first();
                                    $household = $firstResident->household;
                                @endphp
                                <tr class="bg-gray-100 hover:bg-gray-200 transition">
                                    <td class="border border-gray-300 py-3 px-4" colspan="3">
                                        <strong>No KK:</strong> {{ optional($household)->nomor_kartu_keluarga ?? '-' }}
                                    </td>
                                    <td class="border border-gray-300 py-3 px-4" colspan="9">
                                        <strong>Alamat:</strong> {{ optional($household)->alamat ?? '-' }}
                                    </td>
                                </tr>
                                @foreach ($group as $resident)
                                    <tr class="hover:bg-gray-200 transition">
                                        <td class="border border-gray-300 py-3 px-4">{{ $noGroup++ }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nik }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->tempat_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->tanggal_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">
                                            @if ($resident->jenis_kelamin === 'laki_laki')
                                                Laki-Laki
                                            @else
                                                Perempuan
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->status_hubungan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->agama }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->pendidikan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->pekerjaan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap_ayah }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap_ibu }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>    
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
