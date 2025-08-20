<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="px-8 py-12">
                    <div class="mb-10 border-b pb-6">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Anggota Struktur</h1>
                        <p class="text-gray-600">Isi form berikut untuk menambahkan anggota baru ke struktur organisasi
                        </p>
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

                    <form action="{{ route('super_admin.government_structure.store') }}" method="POST"
                        enctype="multipart/form-data" class="max-w-2xl mx-auto">
                        @csrf

                        <div class="space-y-8">

                            <div>
                                <label for="jabatan"
                                    class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                                <input type="text" id="jabatan" name="jabatan"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                    placeholder="Contoh: Kepala Desa">
                            </div>

                            <div>
                                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama
                                    Lengkap</label>
                                <input type="text" id="nama" name="nama"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                    placeholder="Masukkan nama lengkap">
                            </div>
                            
                            <div>
                                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Fungsi Jabatan</label>
                                <input type="text" id="deskripsi" name="deskripsi"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                    placeholder="Masukkan Pekerjaan">
                            </div>

                            <div>
                                <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">Foto
                                    Profil</label>
                                <div class="relative">
                                    <input type="file" id="foto" name="foto"
                                        class="w-full file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors duration-200">
                                </div>
                                <p class="mt-2 text-sm text-gray-500">Format: JPG, PNG (Maks. 2MB)</p>
                            </div>

                            <div>
                                <label for="posisi" class="block text-sm font-medium text-gray-700 mb-2">Urutan
                                    Hierarki</label>
                                <input type="number" id="posisi" name="posisi"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                    placeholder="Contoh: 1 (untuk posisi tertinggi)">
                                <p class="mt-2 text-sm text-gray-500">Angka lebih kecil menunjukkan posisi lebih tinggi
                                </p>
                            </div>

                            <div class="pt-6">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    Simpan Data
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
