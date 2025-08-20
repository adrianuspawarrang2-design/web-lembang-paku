<x-app-layout>
    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1>Informasi Dusun</h1>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex justify-end mb-4">
                        <a href="{{ route('super_admin.population_data.create') }}"
                            class="bg-blue-600 text-gray-50 p-2 rounded">Tambah Dusun</a>
                    </div>
                    <table class="min-w-full table-auto border-collapse border border-gray-400">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 text-left py-3 px-4">No</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Nama Dusun</th>
                                <th class="border border-gray-300 text-left py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hamlets as $index => $hamlet)
                                <tr>
                                    <td class="border border-gray-300 py-3 px-4">{{ $index + 1 }}</td>
                                    <td class="border border-gray-300 py-3 px-4">{{ $hamlet->name }}</td>
                                    <td class="border border-gray-300 py-3 px-4 flex justify-center gap-2">
                                        <a href="" class="text-green-600 shadow bg-green-100 p-2"><i
                                                class="fa-solid fa-eye"></i></a>
                                        <a href="{{ route('super_admin.population_data.edit', $hamlet->id) }}"
                                            class="text-blue-600 shadow bg-blue-100 p-2"><i
                                                class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="{{ route('super_admin.population_data.destroy', $hamlet->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 shadow bg-red-100 p-2">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
