<x-app-layout>
    <div class="min-h-screen">
        <div class="max-w-7xl mx-auto md:p-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 md:p-8 space-y-8">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-800 dark:text-white mb-2">
                                Permohonan Layanan #{{ $service->id }}
                            </h1>
                            <div
                                class="flex flex-col md:flex-row items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                <span>Diajukan pada:
                                    {{ \Carbon\Carbon::parse($service->waktu_diserahkan)->translatedFormat('d F Y H:i') }}</span>
                                <span class="mx-1">•</span>
                                <span
                                    class="px-2 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 text-xs">
                                    @switch($service->jenis_layanan)
                                        @case('surat_kematian')
                                            Surat Keterangan Kematian
                                            @break
                                        @case('surat_keterangan_usaha')
                                            Surat Keterangan Usaha
                                            @break
                                        @case('surat_pindah_penduduk')
                                            Surat Keterangan Pindah Penduduk
                                            @break
                                        @case('surat_tidak_mampu')
                                            Surat Keterangan Tidak Mampu
                                            @break
                                        @default
                                            Jenis Layanan Tidak Dikenali
                                    @endswitch
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="space-y-4">
                            <div class="border-l-4 border-blue-500 pl-4">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">
                                    Informasi Pemohon
                                </h3>
                            </div>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">NIK</dt>
                                    <dd class="mt-1 text-gray-900 dark:text-gray-200">{{ $service->nik_pemohon }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                                    <dd class="mt-1 text-gray-900 dark:text-gray-200">{{ $service->nama_pemohon }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Alamat</dt>
                                    <dd class="mt-1 text-gray-900 dark:text-gray-200">{{ $service->alamat_pemohon }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kontak</dt>
                                    <dd class="mt-1 space-y-1">
                                        <div class="text-gray-900 dark:text-gray-200">{{ $service->no_hp_pemohon }}</div>
                                        <div class="text-blue-600 dark:text-blue-400">{{ $service->email_pemohon ?? '-' }}</div>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="space-y-4">
                            <div class="border-l-4 border-blue-500 pl-4">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">
                                    Detail Permohonan
                                </h3>
                            </div>

                            @php
                                $labelMap = [
                                    'deceased_name' => 'Nama Almarhum',
                                    'deceased_date' => 'Tanggal Meninggal',
                                    'cause_of_death' => 'Penyebab Kematian',
                                    'business_name' => 'Nama Usaha',
                                    'business_address' => 'Alamat Usaha',
                                    'business_type' => 'Jenis Usaha',
                                    'destination_address' => 'Alamat Tujuan',
                                    'relocation_date' => 'Tanggal Pindah',
                                    'jenis_kelamin' => 'Jenis Kelamin',
                                    'tempat_lahir' => 'Tempat Lahir',
                                    'tanggal_lahir' => 'Tanggal Lahir',
                                    'agama' => 'Agama',
                                    'pekerjaan' => 'Pekerjaan',
                                    'rt_rw' => 'RT / RW',
                                    'dusun' => 'Dusun',
                                ];
                            @endphp

                            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($service->details as $detail)
                                    <div class="bg-gray-50 dark:bg-gray-700/30 p-4 rounded-lg">
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                            {{ $labelMap[$detail->kata_kunci] ?? ucwords(str_replace('_', ' ', $detail->kata_kunci)) }}
                                        </dt>
                                        <dd class="mt-1 text-gray-900 dark:text-gray-200 break-words">
                                            {{ $detail->nilai }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>

                    <div class="border-t dark:border-gray-700 pt-6">
                        <div class="flex flex-col sm:flex-row justify-end gap-3">
                            <form action="{{ route('super_admin.service.reject', $service) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full px-6 py-2.5 border border-red-600 text-red-600 dark:text-red-400 
                                               hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors
                                               flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Tolak Permohonan
                                </button>
                            </form>

                            <form action="{{ route('super_admin.service.approve', $service) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white 
                                               rounded-lg transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Setujui Permohonan
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
