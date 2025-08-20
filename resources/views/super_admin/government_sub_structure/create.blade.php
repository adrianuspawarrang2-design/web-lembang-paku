<x-app-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">

                <div class="px-8 py-8">
                    <div class="mb-10 border-b pb-6">
                        <h1 class="text-xl font-bold text-gray-800 mb-2">
                            Tambah Sub Struktur Baru
                        </h1>
                        <p class="text-gray-600">
                            Untuk Jabatan Utama: {{ $mainStructure->jabatan }} ({{ $mainStructure->nama }})
                        </p>
                    </div>

                    <div class="px-6 py-8">
                        <form action="{{ route('super_admin.government_sub_structure.store', $mainStructure->id) }}"
                            method="POST" enctype="multipart/form-data" class="max-w-3xl mx-auto">
                            @csrf

                            <div class="space-y-8 divide-y divide-gray-200">

                                <div class="space-y-6">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Jabatan
                                                <span class="text-red-500">*</span>
                                            </label>
                                            <div class="mt-1 relative rounded-md shadow-sm">
                                                <input type="text" name="jabatan" required
                                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full px-4 py-3 sm:text-sm border-gray-300 rounded-lg placeholder-gray-400"
                                                    placeholder="Contoh: Seksi Acara">
                                            </div>
                                            @error('jabatan')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Nama Pejabat
                                                <span class="text-red-500">*</span>
                                            </label>
                                            <div class="mt-1 relative rounded-md shadow-sm">
                                                <input type="text" name="nama" required
                                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full px-4 py-3 sm:text-sm border-gray-300 rounded-lg placeholder-gray-400"
                                                    placeholder="Nama lengkap pejabat">
                                            </div>
                                            @error('nama')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Fungsi Jabatan
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <input type="text" name="deskripsi" required
                                                class="focus:ring-blue-500 focus:border-blue-500 block w-full px-4 py-3 sm:text-sm border-gray-300 rounded-lg placeholder-gray-400"
                                                placeholder="Masukkan pekerjaan">
                                        </div>
                                        @error('deskripsi')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Foto Profil
                                        </label>
                                        <div class="mt-1">
                                            <label for="photo-input" class="cursor-pointer">
                                                <div
                                                    class="flex justify-center items-center px-6 pt-5 pb-6 border-2 border-dashed border-gray-300 rounded-xl hover:border-blue-500 transition-colors">
                                                    <div class="space-y-1 text-center">
                                                        <svg class="mx-auto h-12 w-12 text-gray-400"
                                                            stroke="currentColor" fill="none" viewBox="0 0 48 48"
                                                            aria-hidden="true">
                                                            <path
                                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                                stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                        <div class="flex flex-col items-center text-sm text-gray-600">
                                                            <span class="font-medium text-blue-600 hover:text-blue-500">
                                                                Upload file foto
                                                            </span>
                                                            <p class="text-xs mt-1">PNG, JPG, JPEG (Maks. 2MB)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                            <input type="file" name="foto" id="photo-input" accept="image/*"
                                                class="sr-only">
                                        </div>
                                        @error('foto')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Urutan Prioritas
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <input type="number" name="posisi" required min="1"
                                                class="focus:ring-blue-500 focus:border-blue-500 block w-full px-4 py-3 sm:text-sm border-gray-300 rounded-lg placeholder-gray-400"
                                                placeholder="Contoh: 1">
                                        </div>
                                        <p class="mt-2 text-sm text-gray-500">
                                            Menentukan urutan tampilan dalam struktur organisasi
                                        </p>
                                        @error('posisi')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="pt-6">
                                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                                        <a href="{{ route('super_admin.government_sub_structure.index', $mainStructure->id) }}"
                                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors
                                              flex items-center justify-center gap-2">
                                            <i class="fas fa-times"></i>
                                            Batal
                                        </a>
                                        <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors
                                                   flex items-center justify-center gap-2 shadow-sm">
                                            <i class="fas fa-save"></i>
                                            Simpan Sub Struktur
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
