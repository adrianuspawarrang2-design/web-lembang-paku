<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="overflow-hidden bg-white shadow-lg sm:rounded-lg">
            <div class="px-6 py-8">
                <h1 class="text-xl font-bold text-gray-900 mb-8">Struktur Organisasi Lembang Paku</h1>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-4 flex justify-end">
                    <a href="{{ route('super_admin.government_structure.create') }}"
                        class="bg-blue-600 text-white px-6 py-3 rounded transition duration-300 hover:bg-blue-700">
                        Tambah Struktur Baru
                    </a>
                </div>

                <div class="tree-container">
                    @php
                        $groupedStructures = $structures->groupBy('posisi');
                    @endphp

                    @foreach ($groupedStructures as $posisi => $group)
                        <div
                            class="flex flex-col md:flex-row justify-center items-center md:space-x-4 space-y-4 md:space-y-0 mb-4">
                            @foreach ($group as $structure)
                                <div
                                    class="w-full md:max-w-[200px] md:w-auto shadow-lg bg-violet-200 flex flex-col items-center justify-center p-4 rounded-md transition-transform transform hover:scale-105">
                                    @if ($structure->foto)
                                        <img src="{{ asset('storage/' . $structure->foto) }}" alt="Photo"
                                            class="w-32 h-32 rounded-full mb-4 border-4 border-blue-500">
                                    @endif
                                    <div class="mb-4">
                                        <h3 class="text-xl font-semibold text-gray-800 text-center">{{ $structure->nama }}</h3>
                                        <p class="text-gray-600 text-center">{{ $structure->jabatan }}</p>
                                        <p class="text-gray-600 job-wrapper">
                                            <span class="short">{{ \Illuminate\Support\Str::limit($structure->deskripsi, 12) }}</span>
                                            <span class="full" style="display: none;">{{ $structure->deskripsi }}</span>
                                            <a href="#" class="read-toggle text-blue-600 hover:underline ml-1 text-sm">
                                              Read more
                                            </a>
                                        </p>                                          
                                    </div>
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('super_admin.government_structure.edit', $structure->id) }}"
                                                class="bg-blue-600 text-white w-20 h-10 rounded transition duration-300 hover:bg-blue-700 flex justify-center items-center">
                                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                            </a>

                                            <form
                                                action="{{ route('super_admin.government_structure.destroy', $structure->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-600 text-white w-20 h-10 rounded transition duration-300 hover:bg-red-700 flex justify-center items-center">
                                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <a href="{{ route('super_admin.government_sub_structure.index', $structure->id) }}"
                                            class="bg-green-600 text-white w-40 h-10 rounded transition duration-300 hover:bg-green-700 flex justify-center items-center">
                                            <i class="fa-solid fa-folder-tree mr-1"></i> Sub Struktur
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.read-toggle').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          const wrapper = this.closest('.job-wrapper');
          const shortTxt = wrapper.querySelector('.short');
          const fullTxt  = wrapper.querySelector('.full');
  
          if (fullTxt.style.display === 'none') {
            fullTxt.style.display = 'inline';
            shortTxt.style.display = 'none';
            this.textContent = 'Read less';
          } else {
            fullTxt.style.display = 'none';
            shortTxt.style.display = 'inline';
            this.textContent = 'Read more';
          }
        });
      });
    });
</script>
  
