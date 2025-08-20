<x-app-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6">
                    <h1 class="text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl font-bold text-gray-800 mb-4">
                        Data Penduduk Pindah
                    </h1>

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
                                    <th class="border border-gray-300 text-left py-3 px-4">Tanggal Pindah</th>
                                    <th class="border border-gray-300 text-left py-3 px-4">Alamat Baru</th>
                                    <th class="border border-gray-300 text-left py-3 px-4">Alasan Pindah</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800 text-sm font-sm">
                                @forelse ($residentMoves as $residentMove)
                                    <tr class="hover:bg-gray-100 transition">
                                        <td class="border border-gray-300 py-3 px-4">{{ $loop->iteration }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->nama_lengkap }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->nik }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->tempat_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->tanggal_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->jenis_kelamin }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->status_hubungan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->agama }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->pendidikan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->pekerjaan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->nama_lengkap_ayah }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->nama_lengkap_ibu }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->tanggal_pindah }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->alamat_baru }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentMove->alasan_pindah }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="15" class="text-center py-4 text-gray-500">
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
