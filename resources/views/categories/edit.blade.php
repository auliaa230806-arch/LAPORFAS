
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Kategori</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('categories.update', $category) }}"
              method="POST" class="bg-white p-6 rounded shadow max-w-xl">
            @csrf
            @method('PUT')

            <label>Nama kategori</label>
            <input name="nama_kategori"
                   value="{{ old('nama_kategori', $category->nama_kategori) }}"
                   class="w-full border rounded p-2 mb-3">

            @error('nama_kategori')
                <p class="text-red-600">{{ $message }}</p>
            @enderror

            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="w-full border rounded p-2 mb-3">{{ old('deskripsi', $category->deskripsi) }}</textarea>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Perbarui
            </button>
        </form>
    </div>
</x-app-layout>
