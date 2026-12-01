
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Laporan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('complaints.update', $complaint) }}"
              method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
            @csrf
            @method('PUT')

            <label>Kategori</label>
            <select name="category_id" class="w-full border rounded p-2 mb-3">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $complaint->category_id) == $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <label>Judul</label>
            <input name="judul"
                   value="{{ old('judul', $complaint->judul) }}"
                   class="w-full border rounded p-2 mb-3">

            <label>Deskripsi</label>
            <textarea name="isi" rows="5"
                      class="w-full border rounded p-2 mb-3">{{ old('isi', $complaint->isi) }}</textarea>

            <label>Lokasi</label>
            <input name="lokasi"
                   value="{{ old('lokasi', $complaint->lokasi) }}"
                   class="w-full border rounded p-2 mb-3">

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>
        </form>
    </div>
</x-app-layout>
