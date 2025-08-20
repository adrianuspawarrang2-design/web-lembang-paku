<x-app-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-violet-100 rounded-xl shadow-sm p-6 mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            <span class="text-blue-600">Sub Struktur dari:</span>
                            {{ $mainStructure->jabatan }}
                        </h1>
                        <p class="mt-2 text-gray-600">
                            <span class="font-medium">Pemegang Jabatan:</span>
                            {{ $mainStructure->nama }}
                        </p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-medium">
                            <i class="fas fa-layer-group mr-2"></i>
                            Total Sub Struktur: {{ $subStructures->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:justify-between gap-4 mb-8">
                <a href="{{ route('super_admin.government_structure.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg transition-all 
                          flex items-center justify-center gap-2 shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Struktur Utama
                </a>
                <a href="{{ route('super_admin.government_sub_structure.create', $mainStructure->id) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-all 
                          flex items-center justify-center gap-2 shadow-sm">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Sub Struktur
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($subStructures as $sub)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="relative h-48 w-full">
                            @if ($sub->foto)
                                <img src="{{ asset('storage/' . $sub->foto) }}" alt="{{ $sub->nama }}"
                                    class="w-full h-full object-cover rounded-t-xl">
                            @else
                                <div class="w-full h-full bg-gray-100 rounded-t-xl flex items-center justify-center">
                                    <i class="fas fa-user-circle text-gray-400 text-6xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-2 right-2 flex gap-2">
                                <a href="{{ route('super_admin.government_sub_structure.edit', $sub->id) }}"
                                    class="px-4 py-2 text-blue-600 bg-blue-100 hover:bg-blue-200 rounded-full shadow-sm 
                                          transition-colors duration-200">
                                    <i class="fas fa-pencil-alt"></i> Edit
                                </a>

                                <form action="{{ route('super_admin.government_sub_structure.destroy', $sub->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 text-red-600 bg-red-100 hover:bg-red-200 rounded-full shadow-sm 
                                                   transition-colors duration-200"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1 truncate">
                                {{ $sub->jabatan }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-2 truncate">
                                {{ $sub->nama }}
                            </p>
                            <p class="text-gray-600 text-sm mb-2 truncate">
                                {{ $sub->deskripsi }}
                            </p>
                            <div class="flex items-center justify-end text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-sort-numeric-down"></i>
                                    Urutan: {{ $sub->posisi }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-400 text-4xl mb-4">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3 class="text-gray-500 text-lg font-medium">
                            Belum ada sub struktur yang tersedia
                        </h3>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
