<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-8 py-10">
                <div class="border-b pb-6 mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Strategi Pembangunan</h1>
                    <p class="text-gray-600">Perbarui informasi strategi pengembangan desa</p>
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

                <form action="{{ route('super_admin.village_strategy.update', $strategy->id) }}" method="POST"
                    enctype="multipart/form-data" class="max-w-2xl mx-auto space-y-6">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="jenis" value="strategi">

                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul
                            Strategi</label>
                        <input type="text" id="judul" name="judul" required
                            value="{{ old('judul', $strategy->judul) }}"
                            placeholder="Contoh: Pengembangan Ekonomi Lokal"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi
                            Strategi</label>
                        <textarea id="deskripsi" name="deskripsi" required rows="4"
                            placeholder="Jelaskan detail strategi dan target pencapaian"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">{{ old('deskripsi', $strategy->deskripsi) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                                Mulai</label>
                            <div class="relative">
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                    value="{{ old('tanggal_mulai', $strategy->tanggal_mulai) }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                            </div>
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai
                                (Opsional)</label>
                            <div class="relative">
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                    value="{{ old('tanggal_selesai', $strategy->tanggal_selesai) }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar Strategi
                            Kegiatan
                            (Opsional)</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">Format gambar yang didukung: JPEG, PNG, JPG, GIF (Maksimal
                            2MB)</p>
                        @if ($strategy->gambar)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $strategy->gambar) }}" alt="Gambar Saat Ini"
                                    class="w-32 h-32 object-cover rounded-lg">
                            </div>
                        @endif
                    </div>

                    <div class="pt-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-700">Jadwal Kegiatan</h3>
                            <button type="button" onclick="addScheduleField()"
                                class="text-blue-600 hover:text-blue-800 flex items-center text-sm">
                                <i class="fas fa-plus-circle mr-1"></i> Tambah Jadwal
                            </button>
                        </div>

                        <div id="schedule-container" class="space-y-4">
                            @foreach ($strategy->schedules as $index => $schedule)
                                <div class="schedule-item flex gap-4 items-start">
                                    <div class="flex-1">
                                        <input type="datetime-local" name="schedules[{{ $index }}][jadwal]"
                                            value="{{ \Carbon\Carbon::parse($schedule->jadwal)->translatedFormat('Y-m-d\TH:i') }}"
                                            class="w-full px-4 py-2 rounded-lg border border-gray-300" required>
                                        <input type="hidden" name="schedules[{{ $index }}][id]"
                                            value="{{ $schedule->id }}">
                                    </div>
                                    <button type="button" onclick="removeScheduleField(this)"
                                        class="text-red-600 hover:text-red-800 mt-2">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    let scheduleIndex = 1;

    function addScheduleField() {
        const container = document.getElementById('schedule-container');
        const newItem = document.createElement('div');
        newItem.className = 'schedule-item flex gap-4 items-start';
        newItem.innerHTML = `
            <div class="flex-1">
                <input type="datetime-local" name="schedules[${scheduleIndex}][jadwal]" 
                       class="w-full px-4 py-2 rounded-lg border border-gray-300" required>
            </div>
            <button type="button" onclick="removeScheduleField(this)" 
                    class="text-red-600 hover:text-red-800 mt-2">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(newItem);
        scheduleIndex++;
    }

    function removeScheduleField(button) {
        button.closest('.schedule-item').remove();
    }
</script>
