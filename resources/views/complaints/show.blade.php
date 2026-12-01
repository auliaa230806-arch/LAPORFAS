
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


@if($complaint->status === 'pending' &&
    ($complaint->user_id === auth()->id() ||
     auth()->user()->role === 'admin'))

    <h3 class="font-bold mt-6">Upload Bukti Foto</h3>

    <form action="{{ route('complaints.attachments.store', $complaint) }}"
          method="POST" enctype="multipart/form-data"
          class="mt-3">
        @csrf

        <input type="file" name="foto" accept="image/*" required>

        <input type="text" name="keterangan"
               placeholder="Keterangan foto"
               class="border rounded p-2">

        <button class="bg-blue-600 text-white p-2 rounded">
            Upload Foto
        </button>
    </form>
@endif

<h3 class="font-bold mt-6">Bukti Foto</h3>

@foreach($complaint->attachments as $attachment)
    <div class="mt-3">
        <img src="{{ asset('storage/' . $attachment->file_path) }}"
             alt="Bukti kerusakan"
             class="w-64 rounded">

        <p>{{ $attachment->keterangan }}</p>

        @if($complaint->status === 'pending' &&
            ($complaint->user_id === auth()->id() ||
             auth()->user()->role === 'admin'))

            <form action="{{ route('attachments.destroy', $attachment) }}"
                  method="POST">
                @csrf
                @method('DELETE')

                <button class="text-red-600">Hapus Foto</button>
            </form>
        @endif
    </div>
@endforeach


@if(auth()->user()->role === 'admin')
    <div class="mt-8 border-t pt-5">
        <h3 class="font-bold">Berikan Tanggapan</h3>

        <form action="{{ route('complaints.responses.store', $complaint) }}"
              method="POST">
            @csrf

            <textarea name="isi_tanggapan"
                      rows="4"
                      class="w-full border rounded p-2 mt-2"
                      required></textarea>

            <button class="bg-blue-600 text-white p-2 rounded mt-2">
                Kirim Tanggapan
            </button>
        </form>

        <h3 class="font-bold mt-6">Ubah Status Laporan</h3>

        <form action="{{ route('complaints.status.update', $complaint) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <select name="status" class="border rounded p-2">
                <option value="verified">Verified</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="rejected">Rejected</option>
            </select>

            <button class="bg-green-600 text-white p-2 rounded">
                Perbarui Status
            </button>
        </form>
    </div>
@endif
        </div>
    </div>
</x-app-layout>
