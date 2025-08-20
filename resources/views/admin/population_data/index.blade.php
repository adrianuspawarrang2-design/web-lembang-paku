<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Data Kartu Keluarga Penduduk</h1>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-end mb-4">
                    <button x-data="" x-on:click="$dispatch('open-modal', 'add-households')"
                        class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg font-semibold flex items-center">
                        <i class="fa-solid fa-plus mr-2"></i> Tambah KK
                    </button>
                </div>

                <table class="min-w-full table-auto border-collapse border border-gray-400">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="border border-gray-300 text-left py-3 px-4">No</th>
                            <th class="border border-gray-300 text-left py-3 px-4">Nomor Kartu Keluarga</th>
                            <th class="border border-gray-300 text-left py-3 px-4">Alamat</th>
                            <th class="border border-gray-300 text-left py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($households as $index => $household)
                            <tr class="hover:bg-gray-100 transition">
                                <td class="border border-gray-300 py-3 px-4">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 py-3 px-4">{{ $household->nomor_kartu_keluarga }}
                                </td>
                                <td class="border border-gray-300 py-3 px-4">{{ $household->alamat }}</td>
                                <td class="border border-gray-300 py-3 px-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.population_data_detail.index', $household->id) }}"
                                            class="text-green-600 shadow bg-green-100 p-2 rounded hover:bg-green-200 transition flex items-center justify-center w-10 h-10">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <button x-data=""
                                            x-on:click="
                                                $dispatch('open-modal', 'edit-households');
                                                $dispatch('edit-data', {{ json_encode([
                                                    'id' => $household->id,
                                                    'nomor_kartu_keluarga' => $household->nomor_kartu_keluarga,
                                                    'alamat' => $household->alamat,
                                                ]) }})"
                                            class="text-blue-600 bg-blue-100 p-2 rounded hover:bg-blue-200 transition flex items-center justify-center w-10 h-10">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <button type="button" data-id="{{ $household->id }}"
                                            class="text-red-600 shadow bg-red-100 p-2 rounded hover:bg-red-200 transition flex items-center justify-center w-10 h-10 delete-btn">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

    <x-modal name="add-households" maxWidth="2xl" x-show="false">
        <div class="px-6 py-4">
            <h2 class="text-lg font-semibold mb-4">Tambah Rumah Tangga</h2>

            <form action="{{ route('admin.population_data.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Kartu Keluarga</label>
                    <input type="number" name="nomor_kartu_keluarga" class="w-full px-3 py-2 border rounded-lg" required
                        placeholder="Contoh: RT-001">
                    @error('nomor_kartu_keluarga')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                    <textarea name="alamat" class="w-full px-3 py-2 border rounded-lg" rows="3" required
                        placeholder="Alamat lengkap"></textarea>
                </div>
                @error('alamat')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                        x-on:click="$dispatch('close-modal', 'add-households')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="edit-households" maxWidth="2xl">
        <div class="px-6 py-4">
            <h2 class="text-lg font-semibold mb-4">Edit Rumah Tangga</h2>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Kartu Keluarga</label>
                    <input type="number" name="nomor_kartu_keluarga" id="edit_nomor_kartu_keluarga"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: RT-001">
                    @error('nomor_kartu_keluarga')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                    <textarea name="alamat" id="edit_alamat" class="w-full px-3 py-2 border rounded-lg" rows="3" required
                        placeholder="Alamat lengkap"></textarea>
                </div>
                @error('alamat')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                        x-on:click="$dispatch('close-modal', 'edit-households')">Batal</button>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="delete-households" maxWidth="lg" :show="false">
        <div class="px-6 py-4">
            <div class="flex items-center mb-4">
                <i class="fa-solid fa-exclamation-triangle text-yellow-500 text-3xl mr-2"></i>
                <h2 class="text-lg font-semibold">Konfirmasi Penghapusan</h2>
            </div>
            <p class="mb-4 text-gray-700">Apakah Anda yakin ingin menghapus data Kartu Keluarga ini? Tindakan ini tidak
                dapat dibatalkan.</p>

            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                    x-on:click="$dispatch('close-modal', 'delete-households')">Batal</button>
                <form id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center">
                        <i class="fa-solid fa-trash mr-2"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-modal>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.addEventListener('edit-data', event => {
            const data = event.detail;

            document.getElementById('editForm').action = `/admin/population-data/${data.id}`;
            document.getElementById('edit_nomor_kartu_keluarga').value = data.nomor_kartu_keluarga;
            document.getElementById('edit_alamat').value = data.alamat;
        });
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            const form = document.getElementById('deleteForm');
            form.action = `/admin/population-data/${id}`;

            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'delete-households'
            }));
        });
    });
</script>
