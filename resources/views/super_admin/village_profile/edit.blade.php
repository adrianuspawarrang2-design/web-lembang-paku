<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="overflow-hidden bg-white shadow-lg sm:rounded-lg">
            <div class="px-6 py-8 border-b">
                <h1 class="text-xl font-bold text-gray-800 mb-2">Edit Profil Lembang Paku
                </h1>
            </div>

            <div class="space-y-4">
                @if (session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow-sm">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-400 mr-3"></i>
                            <span class="text-green-700 font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg shadow-sm">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                            <span class="text-red-700 font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow-sm">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-3"></i>
                            <div>
                                <h4 class="text-yellow-700 font-medium mb-2">Perhatian:</h4>
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="text-yellow-700 text-sm">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl shadow-xl overflow-hidden md:px-12">
                <form action="{{ route('super_admin.manage_village_profile.update', $profile->id) }}" method="POST"
                    enctype="multipart/form-data" class="p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    <div class="mb-8">
                        <label for="sejarah" class="block text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-landmark mr-2 text-blue-500"></i>Sejarah Desa
                        </label>
                        <textarea id="sejarah" name="sejarah" rows="5"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                            required>{{ old('sejarah', $profile->sejarah) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label for="visi" class="block text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-eye mr-2 text-green-500"></i>Visi Desa
                        </label>
                        <textarea id="visi" name="visi" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-200"
                            required>{{ old('visi', $profile->visi) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label for="misi" class="block text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-bullseye mr-2 text-purple-500"></i>Misi Desa
                        </label>
                        <textarea id="misi" name="misi" rows="5"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-200"
                            required>{{ old('misi', $profile->misi) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-images mr-2 text-yellow-500"></i>Foto Desa
                        </label>

                        <div
                            class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center mb-6
                                  hover:border-blue-500 transition-colors duration-200">
                            <input type="file" id="gambar" name="gambar[]" multiple class="hidden"
                                onchange="previewImages(event)">
                            <label for="gambar" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-600">Drag & drop files atau <span
                                        class="text-blue-600">browse</span>
                                </p>
                                <p class="text-sm text-gray-500 mt-2">Format yang didukung: JPEG, PNG (Maks. 5MB per
                                    file)</p>
                            </label>
                        </div>

                        <div id="image-preview" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6"></div>

                        <input type="hidden" name="deleted_images" id="deleted_images" value="">

                        @if ($profile->gambar)
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Foto Saat Ini</h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    @foreach (json_decode($profile->gambar) as $index => $image)
                                        <div class="group relative aspect-square overflow-hidden rounded-xl shadow-lg"
                                            id="photo-{{ $index }}">
                                            <img src="{{ asset('storage/' . $image) }}" alt="Foto Desa"
                                                class="w-full h-full object-cover transform transition duration-300 group-hover:scale-110">
                                            <div
                                                class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center
                                                opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button type="button"
                                                    class="text-white hover:text-red-400 delete-photo"
                                                    data-index="{{ $index }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 text-center">
                        <button type="submit"
                            class="bg-blue-600 text-white px-8 py-3 rounded-full
                                      shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Perbarui Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function previewImages(event) {
        const previewContainer = document.getElementById('image-preview');
        previewContainer.innerHTML = '';

        Array.from(event.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'aspect-square overflow-hidden rounded-lg shadow-md';
                div.innerHTML = `
                        <img src="${e.target.result}" 
                             class="w-full h-full object-cover transition-transform hover:scale-110"
                             alt="Preview">
                    `;
                previewContainer.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let deletedImages = [];

        document.querySelectorAll('.delete-photo').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const index = this.getAttribute('data-index');

                if (!deletedImages.includes(index)) {
                    deletedImages.push(index);
                    document.getElementById('deleted_images').value = JSON.stringify(
                        deletedImages);
                }

                const photoElement = document.getElementById(`photo-${index}`);
                if (photoElement) {
                    photoElement.remove();
                }
            });
        });
    });
</script>
