<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-8 py-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b pb-6">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-800">Strategi Pembangunan Desa</h1>
                        <p class="text-gray-600 mt-2">Daftar strategi dan rencana pengembangan desa</p>
                    </div>
                    <a href="{{ route('super_admin.village_strategy.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Strategi Baru
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="ml-3 text-sm text-green-700">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="ml-3 text-sm text-red-700">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if ($activities->isEmpty())
                    <div class="text-center py-12">
                        <div class="mb-4 text-gray-400">
                            <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                            </svg>
                        </div>
                        <p class="text-gray-600 text-lg">Belum ada strategi yang tercatat</p>
                    </div>
                @else
                    <div class="rounded-lg border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Judul
                                            Strategi</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Periode</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($activities as $index => $activity)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                                            <td class="px-6 py-4">
                                                <div class="text-gray-900 font-medium">{{ $activity->judul }}</div>

                                                @if (!empty($activity->gambar))
                                                    <div class="flex-shrink-0">
                                                        <img src="{{ asset('storage/' . $activity->gambar) }}"
                                                            alt="Gambar Kegiatan"
                                                            class="w-32 h-16 object-cover rounded-lg">
                                                    </div>
                                                @endif

                                                <div class="text-gray-500 text-sm mt-1 line-clamp-2">
                                                    {{ $activity->deskripsi }}</div>

                                                <div x-data="{ open: false }" class="mt-2">
                                                    <button @click="open = !open"
                                                        class="text-blue-600 text-sm hover:text-blue-800 flex items-center focus:outline-none">
                                                        <i class="fas fa-calendar-alt mr-1"></i>
                                                        Lihat Jadwal
                                                        <i class="fas fa-chevron-down ml-2 text-xs transition-transform"
                                                            :class="{ 'rotate-180': open }"></i>
                                                    </button>

                                                    <div x-show="open" x-transition x-cloak
                                                        class="mt-2 text-sm text-gray-500">
                                                        @foreach ($activity->schedules as $schedule)
                                                            <div class="flex items-center py-1">
                                                                <i class="fas fa-clock mr-2 text-gray-400"></i>
                                                                {{ \Carbon\Carbon::parse($schedule->jadwal)->translatedFormat('d M Y H:i') }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ \Carbon\Carbon::parse($activity->tanggal_mulai)->translatedFormat('d M Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    @if ($activity->tanggal_selesai)
                                                        -
                                                        {{ \Carbon\Carbon::parse($activity->tanggal_selesai)->translatedFormat('d M Y') }}
                                                    @else
                                                        - Sekarang
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @php
                                                    $statusColor =
                                                        $activity->tanggal_selesai && now()->gt($activity->tanggal_selesai)
                                                            ? 'bg-red-100 text-red-800'
                                                            : 'bg-green-100 text-green-800';
                                                @endphp
                                                <span class="px-3 py-1 rounded-full text-sm {{ $statusColor }}">
                                                    @if ($activity->tanggal_selesai && now()->gt($activity->tanggal_selesai))
                                                        Selesai
                                                    @else
                                                        Berjalan
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex items-center justify-end space-x-4">
                                                    <a href="{{ route('super_admin.village_strategy.edit', $activity->id) }}"
                                                        class="text-blue-600 hover:text-blue-900 flex items-center"
                                                        judul="Edit">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                        </svg>
                                                    </a>
                                                    <form
                                                        action="{{ route('super_admin.village_strategy.destroy', $activity->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-900 flex items-center"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus strategi ini?')"
                                                            judul="Hapus">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
