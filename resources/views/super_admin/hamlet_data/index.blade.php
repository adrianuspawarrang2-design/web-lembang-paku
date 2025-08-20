<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-8 py-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b pb-6">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl font-bold text-gray-800">Manajemen Dusun</h1>
                        <p class="text-gray-600 mt-2">Daftar dusun dan pengelola wilayah desa</p>
                    </div>
                    <button x-data="" x-on:click="$dispatch('open-modal', 'add-hamlet')"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Dusun Baru
                    </button>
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

                @if ($hamlets->isEmpty())
                    <div class="text-center py-12">
                        <div class="mb-4 text-gray-400">
                            <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <p class="text-gray-600 text-lg">Belum ada data dusun terdaftar</p>
                    </div>
                @else
                    <div class="rounded-lg border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Dusun
                                        </th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pengguna
                                        </th>
                                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($hamlets as $index => $hamlet)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                                            <td class="px-6 py-4 font-medium text-gray-900">{{ $hamlet->name }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ $hamlet->username }}</td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex items-center justify-end space-x-4">
                                                    <button x-data=""
                                                        x-on:click="$dispatch('open-modal', 'edit-hamlet');
                                                        $dispatch('edit-data', {{ json_encode([
                                                            'id' => $hamlet->id,
                                                            'name' => $hamlet->name,
                                                            'username' => $hamlet->username,
                                                            'password' => $hamlet->password,
                                                        ]) }})"
                                                        class="text-blue-600 shadow bg-blue-100 w-10 h-10">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <button type="button" data-id="{{ $hamlet->id }}"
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
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Dusun -->
    <x-modal name="add-hamlet" maxWidth="2xl" :show="false">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Tambah Dusun Baru</h2>

            <form action="{{ route('super_admin.hamlet_data.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Dusun <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="username" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </div>

                <div class="relative">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password <span
                            class="text-red-500">*</span></label>
                    <input type="password" name="password" required id="new-password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    <button type="button" onclick="togglePassword('new-password', 'new-eye-icon')"
                        class="absolute right-3 top-10 text-gray-400 hover:text-gray-600">
                        <i id="new-eye-icon" class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <input type="hidden" name="role" value="admin">

                <div class="flex justify-end space-x-4 mt-8">
                    <button type="button" x-on:click="$dispatch('close-modal', 'add-hamlet')"
                        class="px-6 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="edit-hamlet" maxWidth="2xl" :show="false">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Data Dusun</h2>

            <form id="editForm" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <input type="hidden" name="role" value="admin">

                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Dusun <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="edit_username" class="block text-sm font-medium text-gray-700 mb-2">Username <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="username" id="edit_username" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    @error('username')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative">
                    <label for="edit_password" class="block text-sm font-medium text-gray-700 mb-2">Password
                        Baru</label>
                    <input type="password" name="password" id="edit_password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                        placeholder="Kosongkan jika tidak ingin mengubah">
                    <button type="button" onclick="togglePassword('edit_password', 'edit-eye-icon')"
                        class="absolute right-3 top-10 text-gray-400 hover:text-gray-600">
                        <i id="edit-eye-icon" class="fa-regular fa-eye"></i>
                    </button>
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-4 mt-8">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-hamlet')"
                        class="px-6 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="delete-hamlet" maxWidth="lg" :show="false">
        <div class="px-6 py-4">
            <div class="flex items-center mb-4">
                <i class="fa-solid fa-exclamation-triangle text-yellow-500 text-3xl mr-2"></i>
                <h2 class="text-lg font-semibold">Konfirmasi Penghapusan</h2>
            </div>
            <p class="mb-4 text-gray-700">Apakah Anda yakin ingin menghapus data Dusun ini? Tindakan ini tidak
                dapat dibatalkan.</p>

            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                    x-on:click="$dispatch('close-modal', 'delete-hamlet')">Batal</button>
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
            const form = document.getElementById('editForm');

            form.action = `/super-admin/hamlet-data/${data.id}`;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_username').value = data.username;

        });
    });

    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            const form = document.getElementById('deleteForm');
            form.action = `/super-admin/hamlet-data/${id}`;

            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'delete-hamlet'
            }));
        });
    });
</script>
