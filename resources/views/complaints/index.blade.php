
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Laporan Kerusakan</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <p class="text-green-600 mb-3">{{ session('success') }}</p>
        @endif

        @if(auth()->user()->role === 'masyarakat')
            <a href="{{ route('complaints.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                Buat Laporan
            </a>
        @endif

        <div class="bg-white rounded shadow mt-5 p-4 overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="p-2 text-left">Judul</th>
                        <th class="p-2 text-left">Kategori</th>
                        <th class="p-2 text-left">Pelapor</th>
                        <th class="p-2 text-left">Status</th>
                        <th class="p-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $complaint)
                        <tr class="border-t">
                            <td class="p-2">{{ $complaint->judul }}</td>
                            <td class="p-2">{{ $complaint->category->nama_kategori }}</td>
                            <td class="p-2">{{ $complaint->user->name }}</td>
                            <td class="p-2">{{ $complaint->status }}</td>
                            <td class="p-2">
                                <a class="text-blue-600"
                                   href="{{ route('complaints.show', $complaint) }}">
                                    Detail
                                </a>

                                @if($complaint->status === 'pending')
                                    <a class="text-amber-600 ml-2"
                                       href="{{ route('complaints.edit', $complaint) }}">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center">
                                Belum ada laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $complaints->links() }}
        </div>
    </div>
</x-app-layout>
