<x-app-layout>
    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1>Edit Dusun</h1>
                    <form action="{{ route('super_admin.population_data.update', $hamlet->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name">Nama Dusun</label>
                            <input type="text" name="name" value="{{ $hamlet->name }}" class="block">
                        </div>

                        <button type="submit" class="bg-blue-600 text-gray-50 p-2 rounded">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
