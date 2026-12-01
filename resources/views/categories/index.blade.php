
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Kategori Kerusakan</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <p class="text-green-600 mb-3">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="text-red-600 mb-3">{{ session('error') }}</p>
        @endif

        <a href="{{ route('categories.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Kategori
        </a>

        <div class="mt-5 bg-white p-4 rounded shadow">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="text-left p-2">Nama</th>
                        <th class="text-left p-2">Deskripsi</th>
                        <th class="text-left p-2">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr class="border-t">
                            <td class="p-2">{{ $category->nama_kategori }}</td>
                            <td class="p-2">{{ $category->deskripsi }}</td>
                            <td class="p-2">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="text-blue-600">Edit</a>

                                <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600"
                                        onclick="return confirm('Hapus kategori?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center">
                                Belum ada kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
