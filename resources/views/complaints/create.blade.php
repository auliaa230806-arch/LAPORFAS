
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Buat Laporan Kerusakan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('complaints.store') }}" method="POST"
              class="bg-white p-6 rounded shadow max-w-2xl">
            @csrf

            <label>Kategori</label>
            <select name="category_id" class="w-full border rounded p-2 mb-3">
                <option value="">Pilih kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-600">{{ $message }}</p> @enderror

            <label>Judul laporan</label>
            <input name="judul" value="{{ old('judul') }}"
                   class="w-full border rounded p-2 mb-3">
            @error('judul') <p class="text-red-600">{{ $message }}</p> @enderror

            <label>Deskripsi kerusakan</label>
            <textarea name="isi" rows="5"
                      class="w-full border rounded p-2 mb-3">{{ old('isi') }}</textarea>
            @error('isi') <p class="text-red-600">{{ $message }}</p> @enderror

            <label>Lokasi kerusakan</label>
            <input name="lokasi" value="{{ old('lokasi') }}"
                   class="w-full border rounded p-2 mb-3">
            @error('lokasi') <p class="text-red-600">{{ $message }}</p> @enderror

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Kirim Laporan
            </button>
        </form>
    </div>
</x-app-layout>
