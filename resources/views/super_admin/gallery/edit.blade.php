<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-8 py-10">
                <div class="border-b pb-6 mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Gallery Kegiatan</h1>
                    <p class="text-gray-600">Perbarui informasi gallery kegiatan</p>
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

                <form action="{{ route('super_admin.gallery_update', $gallery->id) }}" method="POST"
                    enctype="multipart/form-data" class="max-w-2xl mx-auto space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul Gallery</label>
                        <input type="text" id="judul" name="judul"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                            value="{{ old('judul', $gallery->judul) }}" placeholder="Contoh: Kegiatan Kerja Bakti 2024"
                            required>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                            rows="4" placeholder="Tambahkan deskripsi lengkap tentang kegiatan">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
                    </div>

                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar Baru</label>
                        <div class="relative">
                            <input type="file" id="gambar" name="gambar"
                                class="w-full file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors duration-200"
                                accept="gambar/*">
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Biarkan kosong jika tidak ingin mengganti gambar</p>

                        @if ($gallery->gambar)
                            <div class="mt-4 p-4 border rounded-lg">
                                <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                                <img src="{{ asset('storage/' . $gallery->gambar) }}" alt="Current Image"
                                    class="max-w-full h-48 rounded-lg object-cover shadow-sm">
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="tanggal_acara" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                            Kegiatan</label>
                        <input type="date" id="tanggal_acara" name="tanggal_acara"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                            value="{{ old('tanggal_acara', $gallery->tanggal_acara ? $gallery->tanggal_acara : '') }}">
                    </div>

                    <div class="pt-6">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Perbarui Gallery
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
