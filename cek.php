<x-app-layout>
    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-xs sm:text-sm md:text-2xl">Detail Informasi Rumah Tangga Penduduk
                    </h1>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex justify-end mb-4">
                        <button x-data="" x-on:click="$dispatch('open-modal', 'add-residents')"
                            class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg font-semibold">Tambah
                            Data</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto border-collapse border border-gray-400">
                            <thead class="bg-gray-50">
                                <tr>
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
                                    <th class="border border-gray-300 text-left py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($residents as $index => $resident)
                                    <tr>
                                        <td class="border border-gray-300 py-3 px-4">{{ $index + 1 }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nik }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">
                                            {{ $resident->tempat_lahir }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->tanggal_lahir }}</td>
                                        <td class="border border-gray-300 py-3 px-4">
                                            @if ($resident->jenis_kelamin === 'laki_laki')
                                                Laki-Laki
                                            @else
                                                Perempuan
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">
                                            @if ($resident->status_hubungan === 'kepala_keluarga')
                                                Kepala Keluarga
                                            @elseif ($resident->status_hubungan === 'suami/istri')
                                                Suami/Istri
                                            @elseif ($resident->status_hubungan === 'anak')
                                                Anak
                                            @else
                                                Lainnya
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->agama }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->pendidikan }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->pekerjaan }}</td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap_ayah }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">{{ $resident->nama_lengkap_ibu }}
                                        </td>
                                        <td class="border border-gray-300 py-3 px-4">
                                            <div class="flex justify-center gap-2">
                                                <button x-data=""
                                                    x-on:click="
                                                    $dispatch('open-modal', 'edit-residents');
                                                    $dispatch('edit-data', {{ json_encode([
                                                        'id' => $resident->id,
                                                        'nama_lengkap' => $resident->nama_lengkap,
                                                        'nik' => $resident->nik,
                                                        'tempat_lahir' => $resident->tempat_lahir,
                                                        'tanggal_lahir' => $resident->tanggal_lahir,
                                                        'jenis_kelamin' => $resident->jenis_kelamin,
                                                        'status_hubungan' => $resident->status_hubungan,
                                                        'agama' => $resident->agama,
                                                        'pendidikan' => $resident->pendidikan,
                                                        'pekerjaan' => $resident->pekerjaan,
                                                        'nama_lengkap_ayah' => $resident->nama_lengkap_ayah,
                                                        'nama_lengkap_ibu' => $resident->nama_lengkap_ibu,
                                                    ]) }})"
                                                    class="text-blue-600 shadow bg-blue-100 p-2 rounded hover:bg-blue-200 transition flex items-center justify-center w-10 h-10">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                <button type="button" data-id="{{ $resident->id }}"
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
    </div>

    <x-modal name="add-residents" maxWidth="2xl" x-show="false">
        <div class="px-6 py-4">
            <h2 class="text-lg font-semibold mb-4">Tambah Rumah Tangga</h2>

            <form action="{{ route('admin.population_data_detail.store', $household->id) }}" method="POST">
                @csrf

                <input type="hidden" name="id_kartu_keluarga" value="{{ $household->id }}">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Andi">
                    @error('nama_lengkap')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">NIK</label>
                    <input type="number" name="nik" value="{{ old('nik') }}"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: 3948293859674832">
                    @error('nik')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Jakarta">
                    @error('tempat_lahir')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" value="{{ old('jenis_kelamin') }}" class="w-full rounded-lg">
                        <option value="laki_laki">Laki-Laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                    <input 
                        type="text" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        value="{{ old('tanggal_lahir', isset($resident) ? \Carbon\Carbon::parse($resident->tanggal_lahir)->format('d/m/Y') : '') }}"
                        placeholder="DD/MM/YYYY"
                        class="w-full px-3 py-2 border rounded-lg" 
                        required
                    >
                    @error('tanggal_lahir')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>                

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">SHDK</label>
                    <select name="status_hubungan" value="{{ old('status_hubungan') }}"
                        class="w-full rounded-lg">
                        <option value="kepala_keluarga">Kepala Keluarga</option>
                        <option value="suami/istri">Istri/Suami</option>
                        <option value="anak kandung">Anak Kandung</option>
                        <option value="anak angkat">Anak Angkat</option>
                        <option value="other">Lainnya</option>
                    </select>
                    @error('status_hubungan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Agama</label>
                    <select name="agama" value="{{ old('agama') }}" class="w-full rounded-lg">
                        <option value="Kristen Protestan">Kristen Protestan</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Islam">Islam</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Konghucu">Konghucu</option>
                        
                    </select>

			
                    @error('agama')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pendidikan</label>
                    <select name="pendidikan" value="{{ old('pendidikan') }}" class="w-full rounded-lg">
                        <option value="Tidak/Belum Sekolah">Tidak/Belum Sekolah</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Sarjana">Sarjana</option>
                        <option value="Pascasarjana">Pascasarjana</option>
                        
                    </select>
                    @error('pendidikan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pekerjaan</label>
                    <select name="pekerjaan" value="{{ old('pekerjaan') }}" class="w-full rounded-lg">
                        <option value="Tidak Bekerja">Tidak Bekerja</option>
                        <option value="Petani">Petani</option>
                        <option value="Nelayan">Nelayan</option>
                        <option value="Pegawai Negeri">Pegawai Negeri</option>
                        <option value="Swasta">Swasta</option>
                        <option value="Wiraswasta">Wiraswasta</option>
                        <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                        <option value="Pekerjaan Lainnya">Pekerjaan Lainnya</option>
                        
                    </select>
                    @error('pekerjaan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Ayah</label>
                    <input type="text" name="nama_lengkap_ayah" value="{{ old('nama_lengkap_ayah') }}"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Budi">
                    @error('nama_lengkap_ayah')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Ibu</label>
                    <input type="text" name="nama_lengkap_ibu" value="{{ old('nama_lengkap_ibu') }}"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Siti">
                    @error('nama_lengkap_ibu')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                        x-on:click="$dispatch('close-modal', 'add-residents')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="edit-residents" maxWidth="2xl" x-show="false">
        <div class="px-6 py-4">
            <h2 class="text-lg font-semibold mb-4">Edit Rumah Tangga</h2>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="id_kartu_keluarga" value="{{ $household->id }}">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap"
                        class="w-full px-3 py-2 border rounded-lg" required>
                    @error('nama_lengkap')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">NIK</label>
                    <input type="number" name="nik" id="edit_nik"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: 3948293859674832">
                    @error('nik')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="edit_tempat_lahir"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Jakarta">
                    @error('tempat_lahir')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="edit_jenis_kelamin" class="w-full rounded-lg">
                        <option value="laki_laki">Laki-Laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                    <input type ="date" name="tanggal_lahir" id="edit_tanggal_lahir"
                        class="w-full px-3 py-2 border rounded-lg" required>
                    @error('tanggal_lahir')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">SHDK</label>
                    <select name="status_hubungan" id="edit_status_hubungan" class="w-full rounded-lg">
                        <option value="kepala_keluarga">Kepala Keluarga</option>
                        <option value="suami/istri">Istri/Suami</option>
                        <option value="anak">Anak</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                    @error('status_hubungan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Agama</label>
                    <input type="text" name="agama" id="edit_agama"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Islam">
                    @error('agama')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pendidikan</label>
                    <input type="text" name="pendidikan" id="edit_pendidikan"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: SMA">
                    @error('pendidikan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pekerjaan</label>
                    <input type="text" name="pekerjaan" id="edit_pekerjaan"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Karyawan">
                    @error('pekerjaan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Ayah</label>
                    <input type="text" name="nama_lengkap_ayah" id="edit_nama_lengkap_ayah"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Budi">
                    @error('nama_lengkap_ayah')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Ibu</label>
                    <input type="text" name="nama_lengkap_ibu" id="edit_nama_lengkap_ibu"
                        class="w-full px-3 py-2 border rounded-lg" required placeholder="Contoh: Siti">
                    @error('nama_lengkap_ibu')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                        x-on:click="$dispatch('close-modal', 'edit-residents')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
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

            document.getElementById('editForm').action =
                `/admin/population-data-detail/${data.id}`;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_nik').value = data.nik;
            document.getElementById('edit_tempat_lahir').value = data.tempat_lahir;
            document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir;
            document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin;
            document.getElementById('edit_status_hubungan').value = data.status_hubungan;
            document.getElementById('edit_agama').value = data.agama;
            document.getElementById('edit_pendidikan').value = data.pendidikan;
            document.getElementById('edit_pekerjaan').value = data.pekerjaan;
            document.getElementById('edit_nama_lengkap_ayah').value = data.nama_lengkap_ayah;
            document.getElementById('edit_nama_lengkap_ibu').value = data.nama_lengkap_ibu;
        })
    })

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            const form = document.getElementById('deleteForm');
            form.action = `/admin/population-data-detail/${id}`;

            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'delete-households'
            }));
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
      flatpickr("#tanggal_lahir", {
        dateFormat: "d/m/Y",     
        allowInput: true,
        locale: {
          firstDayOfWeek: 1    
        },
        maxDate: "today"         
      });
    });
</script>
