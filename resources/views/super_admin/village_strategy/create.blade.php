<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-8 py-10">
                <div class="border-b pb-6 mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Strategi Pembangunan</h1>
                    <p class="text-gray-600">Isi formulir berikut untuk menambahkan strategi baru</p>
                </div>

                <form action="{{ route('super_admin.village_strategy.store') }}" method="POST"
                    enctype="multipart/form-data" class="max-w-2xl mx-auto space-y-6">
                    @csrf

                    <input type="hidden" name="jenis" value="strategi">

                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul
                            Strategi</label>
                        <input type="text" id="judul" name="judul" required
                            placeholder="Contoh: Peningkatan Infrastruktur Jalan"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi
                            Strategi</label>
                        <textarea id="deskripsi" name="deskripsi" required rows="4"
                            placeholder="Jelaskan detail strategi dan tujuan pengembangan"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                                Mulai</label>
                            <div class="relative">
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                            </div>
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai
                                (Opsional)</label>
                            <div class="relative">
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar Strategi
                            Kegiatan
                            (Opsional)</label>
                        <input type="file" id="gambar" name="gambar" accept="gambar/*"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">Format gambar yang didukung: JPEG, PNG, JPG, GIF (Maksimal
                            2MB)</p>
                    </div>

                    <div class="pt-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-700">Jadwal Strategi Kegiatan</h3>
                            <button type="button" onclick="addScheduleField()"
                                class="text-blue-600 hover:text-blue-800 flex items-center text-sm">
                                <i class="fas fa-plus-circle mr-1"></i> Tambah Jadwal
                            </button>
                        </div>

                        <div id="schedule-container" class="space-y-4">
                            <div class="schedule-item flex gap-4 items-start">
                                <div class="flex-1">
                                    <input type="datetime-local" name="jadwal[0]"
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300" required>
                                </div>
                                <button type="button" onclick="removeScheduleField(this)"
                                    class="text-red-600 hover:text-red-800 mt-2">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Strategi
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
                <input type="datetime-local" name="jadwal[${scheduleIndex}]"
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
