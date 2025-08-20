<x-app-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-800 mb-4">
                        Data Penduduk Meninggal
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
                                    <th class="border border-gray-300 text-left py-3 px-4">Tanggal Meninggal</th>
                                    <th class="border border-gray-300 text-left py-3 px-4">Tempat Meninggal</th>
                                    <th class="border border-gray-300 text-left py-3 px-4">Penyebab Kematian</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800 text-sm">
                                @forelse ($residentDeaths as $residentDeath)
                                    <tr class="hover:bg-gray-100 transition">
                                        <td class="border border-gray-300 py-3 px-4">{{ $loop->iteration }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->nama_lengkap }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->nik }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->tempat_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->tanggal_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->jenis_kelamin }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->status_hubungan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->agama }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->pendidikan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->pekerjaan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->nama_lengkap_ayah }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->nama_lengkap_ibu }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->tanggal_meninggal }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->tempat_meninggal }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $residentDeath->penyebab_kematian }}</td>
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
