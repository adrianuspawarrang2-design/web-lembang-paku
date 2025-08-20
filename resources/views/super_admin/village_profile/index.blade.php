<x-app-layout>
    <div class="max-w-7xl mx-auto md:p-6">
        <div class="bg-white rounded-lg overflow-hidden shadow-lg">
            <div class="p-8">
                <h1 class="text-xl font-bold text-gray-800 mb-8">Profil Lembang</h1>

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

                @if ($errors->any())
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc pl-5 space-y-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($profile)
                    <div class="mt-4 text-center space-y-6">
                        <div
                            class="shadow-lg p-6 md:mx-6 text-gray-800 bg-red-50 rounded-xl transition-transform transform hover:scale-105 border-b-4 border-r-4 border-red-500">
                            <h2
                                class="mb-6 text-xl font-bold uppercase relative inline-block after:content-[''] after:block after:w-1/2 after:h-[4px] after:bg-red-500 after:absolute after:-bottom-2 after:left-1/4">
                                Sejarah
                            </h2>
                            <p>{{ $profile->sejarah }}</p>
                        </div>
                        <div
                            class="shadow-lg p-6 md:mx-6 text-gray-800 bg-yellow-50 rounded-xl transition-transform transform hover:scale-105 border-b-4 border-r-4 border-yellow-500">
                            <h2
                                class="mb-6 text-xl font-bold uppercase relative inline-block after:content-[''] after:block after:w-1/2 after:h-[4px] after:bg-yellow-500 after:absolute after:-bottom-2 after:left-1/4">
                                Visi
                            </h2>
                            <p>{{ $profile->visi }}</p>
                        </div>
                        <div
                            class="shadow-lg p-6 md:mx-6 text-gray-800 bg-green-50 rounded-xl transition-transform transform hover:scale-105 border-b-4 border-r-4 border-green-500">
                            <h2
                                class="mb-6 text-xl font-bold uppercase relative inline-block after:content-[''] after:block after:w-1/2 after:h-[4px] after:bg-green-500 after:absolute after:-bottom-2 after:left-1/4">
                                Misi
                            </h2>
                            <p class="whitespace-pre-line text-justify">{{ $profile->misi }}</p>
                        </div>
                        @if ($profile->gambar)
                            <div
                                class="shadow-lg p-6 md:mx-6 text-gray-800 bg-blue-50 rounded-xl transition-transform transform hover:scale-105 border-b-4 border-r-4 border-blue-500">
                                <h2
                                    class="mb-6 text-xl font-bold uppercase relative inline-block after:content-[''] after:block after:w-1/2 after:h-[4px] after:bg-blue-500 after:absolute after:-bottom-2 after:left-1/4">
                                    Foto Desa
                                </h2>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach (json_decode($profile->gambar) as $image)
                                        <div class="overflow-hidden rounded-lg shadow-md">
                                            <img src="{{ asset('storage/' . $image) }}" alt="Foto Desa"
                                                class="w-full h-full object-cover transition-transform transform hover:scale-110">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <a href="{{ route('super_admin.manage_village_profile.edit', $profile->id) }}"
                                class="block mx-6 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 transition-colors rounded-full shadow-md">
                                <i class="fa-solid fa-pen-to-square mr-1"></i>
                                Edit Profil
                            </a>
                        </div>
                    </div>
                @else
                    <form
                        action="{{ isset($profile) ? route('super_admin.manage_village_profile.update', $profile->id) : route('super_admin.manage_village_profile.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($profile))
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label for="sejarah" class="block text-gray-700 font-semibold">Sejarah</label>
                            <textarea id="sejarah" name="sejarah" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('sejarah', $profile->sejarah ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="visi" class="block text-gray-700 font-semibold">Visi</label>
                            <textarea id="visi" name="visi" class="mt-1 block w-full border-gray -300 rounded-md shadow-sm" required>{{ old('visi', $profile->visi ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="misi" class="block text-gray-700 font-semibold">Misi</label>
                            <textarea id="misi" name="misi" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('misi', $profile->misi ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="block text-gray-700 font-semibold">Foto Profil
                                Desa</label>
                            <input type="file" id="gambar" name="gambar[]"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" multiple>
                        </div>

                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-3 rounded-full shadow-md hover:bg-blue-600 transition-colors">
                            {{ isset($profile) ? 'Perbarui Profil' : 'Buat Profil' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
