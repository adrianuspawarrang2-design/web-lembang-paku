<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                    <h1 class="text-xl font-bold text-gray-800 dark:text-white mb-4 md:mb-0">
                        Daftar Permintaan Layanan
                    </h1>
                    <div>
                        <select onchange="window.location.href = this.value"
                            class="block w-full md:w-48 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="{{ request()->fullUrlWithQuery(['order' => 'asc', 'page' => 1]) }}"
                                {{ $order === 'asc' ? 'selected' : '' }}>
                                Permintaan Terlama
                            </option>
                            <option value="{{ request()->fullUrlWithQuery(['order' => 'desc', 'page' => 1]) }}"
                                {{ $order === 'desc' ? 'selected' : '' }}>
                                Permintaan Terbaru
                            </option>
                        </select>
                    </div>
                </div>

                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-100 dark:border-green-900/30 rounded-lg text-green-600 dark:text-green-400">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-900/30 rounded-lg text-red-600 dark:text-red-400">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Jenis Layanan</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Pemohon</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Tanggal Pengajuan</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($services as $service)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $loop->iteration }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        {{ ucwords(str_replace('_', ' ', $service->jenis_layanan)) }}
                                    </td>
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200 font-medium">
                                        {{ $service->nama_pemohon }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($service->waktu_diserahkan)->translatedFormat('d M Y H:i') }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm">
                                        <a href="{{ route('super_admin.service.show', $service) }}"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full text-white bg-blue-600 hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                            </svg>
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-center font-medium text-gray-600 dark:text-white"
                                        colspan="5">
                                        Belum ada permintaan layanan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $services->links() }}
                </div>

                <div class="w-full px-20">
                    <a href="{{ route('super_admin.service.show_approve') }}"
                        class="block text-center bg-blue-600 text-white py-3 rounded-full mb-2 hover:scale-105 transition-all">Daftar
                        Permohonan
                        Diterima</a>
                </div>
                <div class="w-full px-20">
                    <a href="{{ route('super_admin.service.show_reject') }}"
                        class="block text-center bg-red-600 text-white py-3 rounded-full hover:scale-105 transition-all">Daftar
                        Permohonan Ditolak</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
