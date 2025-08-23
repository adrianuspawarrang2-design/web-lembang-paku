<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Lembang Paku</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-50 min-h-screen">
    <!-- Navbar -->
    @include('layouts.navigation')

    <div class="container mx-auto pt-24 px-4 py-8 max-w-3xl">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold mb-2 text-blue-600 dark:text-blue-400">Layanan Masyarakat</h1>
            <p class="text-gray-600 dark:text-gray-400">Silahkan isi formulir berikut untuk mengajukan layanan</p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('service.store') }}" method="POST"
            class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 md:p-8">
            @csrf

            <div class="space-y-6">
                {{-- Jenis Layanan --}}
                <div>
                    <label for="service_type" class="block text-sm font-medium mb-2">Jenis Layanan</label>
                    <select id="service_type" name="service_type" class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors" required>
                        <option value="">-- Pilih Jenis Layanan --</option>
                        <option value="surat_keterangan_usaha" {{ old('service_type') == 'surat_keterangan_usaha' ? 'selected' : '' }}>
                            Surat Keterangan Usaha
                        </option>
                        <option value="surat_pindah_penduduk" {{ old('service_type') == 'surat_pindah_penduduk' ? 'selected' : '' }}>
                            Surat Keterangan Pindah Penduduk
                        </option>
                        <option value="surat_tidak_mampu" {{ old('service_type') == 'surat_tidak_mampu' ? 'selected' : '' }}>
                            Surat Keterangan Tidak Mampu
                        </option>
                        <option value="surat_kematian" {{ old('service_type') == 'surat_kematian' ? 'selected' : '' }}>
                            Surat Keterangan Kematian
                        </option>
                    </select>
                    
                    @error('service_type')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi Pemohon --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="applicant_national_id" class="block text-sm font-medium mb-2">NIK</label>
                        <input
                            type="text"
                            id="applicant_national_id"
                            name="applicant_national_id"
                            class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors"
                            value="{{ old('applicant_national_id') }}"
                            maxlength="16"
                            required
                        >
                       
                        <p id="helper-text" class="mt-1 text-sm text-gray-500 hidden">
                            Masukkan tepat 16 digit angka.
                        </p>
                        @error('applicant_national_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="applicant_name" class="block text-sm font-medium mb-2">Nama Lengkap</label>
                        <input type="text" id="applicant_name" name="applicant_name"
                            class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ old('applicant_name') }}" required>
                        @error('applicant_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="applicant_address" class="block text-sm font-medium mb-2">Alamat</label>
                        <textarea id="applicant_address" name="applicant_address"
                            class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                         focus:outline-none focus:ring-2 focus:ring-blue-500"
                            rows="3" required>{{ old('applicant_address') }}</textarea>
                        @error('applicant_address')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="applicant_phone" class="block text-sm font-medium mb-2">Nomor Telepon</label>
                        <input type="text" id="applicant_phone" name="applicant_phone"
                            class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ old('applicant_phone') }}" maxlength="13" required>
                        @error('applicant_phone')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="applicant_email" class="block text-sm font-medium mb-2">Email (opsional)</label>
                        <input type="email" id="applicant_email" name="applicant_email"
                            class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="{{ old('applicant_email') }}">
                        @error('applicant_email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Detail Jenis Permintaan --}}
                <div id="details-section" class="space-y-6"></div>

                {{-- Tombol Submit --}}
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 
                               rounded-md transition-colors duration-200">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</body>

<script>
    const detailTemplates = {
        surat_kematian: `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Almarhum</label>
                <input type="text" name="deceased_name" 
                       class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Waktu Meninggal</label>
                <input type="date" name="deceased_date" 
                       class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Alasan Meninggal</label>
                <textarea name="cause_of_death" 
                          class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                          rows="2" required></textarea>
            </div>
        </div>`,

        surat_keterangan_usaha: `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Usaha</label>
                <input type="text" name="business_name" 
                       class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Alamat Usaha</label>
                <textarea name="business_address" 
                          class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                          rows="2" required></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Jenis Usaha</label>
                <input type="text" name="business_type" 
                       class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
        </div>`,

        surat_pindah_penduduk: `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Alamat Tempat Pindah</label>
                <textarea name="destination_address" 
                          class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                                 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                          rows="2" required></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Pindah</label>
                <input type="date" name="relocation_date" 
                       class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
        </div>`,

        surat_tidak_mampu: `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                        class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                <option value="" disabled selected>Pilih jenis kelamin</option>
                <option value="Laki-Laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tempat Lahir</label>
                <input type="text" name="tempat_lahir"
                    class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Kota / Kabupaten" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Agama</label>
                <select name="agama"
                        class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                <option value="" disabled selected>Pilih agama</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Islam">Islam</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Pekerjaan</label>
                <input type="text" name="pekerjaan"
                    class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: Guru, Petani, Dll." required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">RT/RW</label>
                <input
                    type="text"
                    id="rt_rw"
                    name="rt_rw"
                    class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('rt_rw', '-/-') }}"
                    pattern="(-\/-|[0-9]{3}\/[0-9]{3})"
                    title="Isi '-/-' jika tidak punya RT/RW, atau format: tiga digit/tiga digit (contoh: 123/456)">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Dusun</label>
                <input type="text" name="dusun"
                    class="w-full px-3 py-2 border rounded-md dark:border-gray-700 dark:bg-gray-700
                            focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Nama dusun" required>
            </div>
        </div>`
    };

    document.getElementById('service_type').addEventListener('change', function () {
        const section = document.getElementById('details-section');
        section.innerHTML = detailTemplates[this.value] || '';
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input  = document.getElementById('applicant_national_id');
        const helper = document.getElementById('helper-text');
    
        function updateColor() {
            const len = input.value.length;
    
            if (len === 0) {
                
                helper.classList.add('hidden');
                input.classList.remove('text-red-600');
                return;
            }
    
           
            helper.classList.remove('hidden');
    
            if (len < 16) {
               
                input.classList.add('text-red-600');
                helper.classList.remove('text-gray-500');
                helper.classList.add('text-red-600');
            } else {
               
                input.classList.remove('text-red-600');
                helper.classList.remove('text-red-600');
                helper.classList.add('text-gray-500');
            }
        }
    
        
        input.addEventListener('input', updateColor);
    
       
        updateColor();
    });
    </script>

</html>
