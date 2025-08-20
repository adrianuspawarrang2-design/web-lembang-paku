<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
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
