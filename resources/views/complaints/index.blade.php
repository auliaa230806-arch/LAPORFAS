<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Daftar Laporan Kerusakan
        </h2>
    </x-slot>

    <div class="p-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(auth()->user()->role === 'masyarakat')
            <a href="{{ route('complaints.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                Buat Laporan
            </a>
        @endif

        <div class="bg-white rounded shadow mt-5 p-4">

            <form action="{{ route('complaints.index') }}"
                  method="GET"
                  class="grid grid-cols-1 md:grid-cols-4 gap-3">

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul atau lokasi..."
                    class="border rounded p-2">

                <select name="category_id"
                        class="border rounded p-2">

                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach

                </select>

                <select name="status" class="border rounded p-2">

                    <option value="">Semua Status</option>

                    @foreach([
                        'pending',
                        'verified',
                        'processing',
                        'completed',
                        'rejected'
                    ] as $status)

                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>

                    @endforeach

                </select>

                <div class="flex gap-2">

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Cari
                    </button>

                    <a href="{{ route('complaints.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Reset Filter
                    </a>

                </div>

            </form>

            <div class="overflow-x-auto mt-5">

                <table class="w-full text-sm">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left">Judul</th>
                            <th class="p-2 text-left">Kategori</th>
                            <th class="p-2 text-left">Pelapor</th>
                            <th class="p-2 text-left">Lokasi</th>
                            <th class="p-2 text-left">Status</th>
                            <th class="p-2 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($complaints as $complaint)

                            <tr class="border-t">

                                <td class="p-2">
                                    {{ $complaint->judul }}
                                </td>

                                <td class="p-2">
                                    {{ $complaint->category->nama_kategori }}
                                </td>

                                <td class="p-2">
                                    {{ $complaint->user->name }}
                                </td>

                                <td class="p-2">
                                    {{ $complaint->lokasi }}
                                </td>

                                <td class="p-2">
                                    {{ ucfirst($complaint->status) }}
                                </td>

                                <td class="p-2">

                                    <a class="text-blue-600"
                                       href="{{ route('complaints.show', $complaint) }}">
                                        Detail
                                    </a>

                                    @if(
                                        auth()->id() === $complaint->user_id &&
                                        $complaint->status === 'pending'
                                    )

                                        <a class="text-amber-600 ml-2"
                                           href="{{ route('complaints.edit', $complaint) }}">
                                            Edit
                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="p-6 text-center text-gray-500">

                                    <p class="font-semibold">
                                        Data laporan tidak ditemukan.
                                    </p>

                                    <p class="mt-1">
                                        Coba gunakan kata kunci atau filter lain.
                                    </p>

                                    <a href="{{ route('complaints.index') }}"
                                       class="inline-block mt-3 text-blue-600 underline">
                                        Reset Filter
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $complaints->links() }}
            </div>

        </div>

    </div>
</x-app-layout>
