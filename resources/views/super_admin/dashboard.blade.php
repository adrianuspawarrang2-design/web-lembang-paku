<x-app-layout>
    <div class="min-h-screen">
        <div class="max-w-7xl mx-auto p-6">

            <div class="grid sm:grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                {{-- Jumlah Dusun --}}
                <div class="bg-red-50 border-b-2 border-r-2 border-red-600 p-6 rounded-xl">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-red-100 dark:bg-red-800 rounded-lg">
                            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-800">Jumlah Dusun</p>
                            <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $jumlahDusun }}</p>
                        </div>
                    </div>
                </div>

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

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc pl-5 space-y-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6">
                    <h1 class="text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl font-light text-gray-800 mb-4">
                        Data Induk Penduduk
                    </h1>

                    <div class="flex justify-between  mb-4">

                        <div>
                            <form action="{{ route('super_admin.dashboard') }}" method="GET">
                                @if (request('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif
                                <select name="admin_id" class="border border-gray-300 rounded-lg">
                                    <option value="">Semua Dusun</option>
                                    @foreach ($admins as $admin)
                                        <option value="{{ $admin->id }}"
                                            {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                            {{ $admin->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="bg-blue-500 text-white rounded-lg px-4 py-2.5 ml-2 hover:bg-blue-600 transition">
                                    Filter
                                </button>
                                <a href="{{ route('super_admin.export_penduduk') }}" target="_blank"
                                class="bg-blue-500 text-white rounded-lg px-4 py-2.5 ml-2 hover:bg-blue-600 transition">
                                Export
                            </a>
                            
                            </form>
                        </div>

                        <div>
                            <form action="{{ route('super_admin.dashboard') }}" method="GET"
                                class="flex items-center">
                                @if (request('admin_id'))
                                    <input type="hidden" name="admin_id" value="{{ request('admin_id') }}">
                                @endif
                                <div class="relative">
                                    <input type="text" name="search" placeholder="Cari..."
                                        value="{{ request('search') }}" class="border border-gray-300 rounded-lg"
                                        style="padding-left: 35px;">
                                    <i
                                        class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                                </div>
                                <button type="submit"
                                    class="bg-blue-500 text-white rounded-lg px-4 py-2.5 ml-2 hover:bg-blue-600 transition">Cari</button>
                            </form>
                        </div>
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
                                    <th class="border border-gray-300 text-left py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800 text-sm font-sm">
                                @php $no = 1; @endphp
                                @forelse ($residents as $householdId => $householdResidents)
                                    @php
                                        $firstResident = $householdResidents->first();
                                    @endphp
                                    <tr class="bg-gray-100 hover:bg-gray-200 transition">
                                        <td class="border border-gray-300 py-3 px-4" colspan="3">
                                            <strong>No KK:</strong> {{ $firstResident->household->nomor_kartu_keluarga }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4" colspan="10">
                                            <strong>Alamat:</strong> {{ $firstResident->household->alamat }}
                                        </td>
                                    </tr>
                                    @foreach ($householdResidents as $resident)
                                        @if (is_object($resident))
                                            <tr class="hover:bg-gray-200 transition">
                                                <td class="border border-gray-300 py-3 px-4">{{ $no++ }}</td>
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
                                                <td class="border border-gray-300 py-3 px-4">
                                                    <a href="{{ route('super_admin.detail', $resident->id) }}"
                                                        class="flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-600 p-2 rounded-lg border border-green-600">
                                                        <i class="fas fa-eye"></i>
                                                        Detail</a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center py-4 text-gray-500">
                                            Tidak ada data penduduk yang ditemukan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
