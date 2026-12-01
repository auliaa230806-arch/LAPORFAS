
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Detail Laporan</h2>
    </x-slot>

    <div class="p-6">
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-2xl font-bold">{{ $complaint->judul }}</h3>

            <p class="mt-3">
                <strong>Kategori:</strong>
                {{ $complaint->category->nama_kategori }}
            </p>

            <p>
                <strong>Pelapor:</strong>
                {{ $complaint->user->name }}
            </p>

            <p>
                <strong>Lokasi:</strong>
                {{ $complaint->lokasi }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $complaint->status }}
            </p>

            <p class="mt-3">
                <strong>Deskripsi:</strong><br>
                {{ $complaint->isi }}
            </p>

            <h3 class="font-bold mt-6">Tanggapan</h3>
            @forelse($complaint->responses as $response)
                <div class="border p-3 mt-2 rounded">
                    <strong>{{ $response->user->name }}</strong>
                    <p>{{ $response->isi_tanggapan }}</p>
                </div>
            @empty
                <p>Belum ada tanggapan.</p>
            @endforelse

            <h3 class="font-bold mt-6">Riwayat Status</h3>
            @forelse($complaint->logs as $log)
                <p>{{ $log->status_lama ?? 'Awal' }}
                    → {{ $log->status_baru }}
                    ({{ $log->waktu }})</p>
            @empty
                <p>Belum ada riwayat status.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
