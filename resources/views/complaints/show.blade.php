<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Detail Laporan
        </h2>
    </x-slot>

    <div class="p-6">

        <div class="bg-white p-6 rounded shadow">

            {{-- FLASH MESSAGE --}}

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            {{-- DETAIL LAPORAN --}}

            <h3 class="text-2xl font-bold">
                {{ $complaint->judul }}
            </h3>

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
                {{ ucfirst($complaint->status) }}
            </p>

            <p class="mt-3">
                <strong>Deskripsi:</strong><br>
                {{ $complaint->isi }}
            </p>

            {{-- TANGGAPAN --}}

            <h3 class="font-bold mt-6">
                Tanggapan
            </h3>

            @forelse($complaint->responses as $response)

                <div class="border p-3 mt-2 rounded">

                    <strong>{{ $response->user->name }}</strong>

                    <p>
                        {{ $response->isi_tanggapan }}
                    </p>

                </div>

            @empty

                <p>Belum ada tanggapan.</p>

            @endforelse

            {{-- RIWAYAT STATUS --}}

            <h3 class="font-bold mt-6">
                Riwayat Status
            </h3>

            @forelse($complaint->logs as $log)

                <p>
                    {{ $log->status_lama ?? 'Awal' }}
                    →
                    {{ $log->status_baru }}
                    ({{ $log->waktu }})
                </p>

            @empty

                <p>Belum ada riwayat status.</p>

            @endforelse

            {{-- UPLOAD FOTO --}}

            @if(
                $complaint->status === 'pending' &&
                (
                    $complaint->user_id === auth()->id() ||
                    auth()->user()->role === 'admin'
                )
            )

                <h3 class="font-bold mt-6">
                    Upload Bukti Foto
                </h3>

                <form
                    action="{{ route('complaints.attachments.store', $complaint) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-3">

                    @csrf

                    <input
                        type="file"
                        name="foto"
                        accept=".jpg,.jpeg,.png"
                        required>

                    @error('foto')
                        <p class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <input
                        type="text"
                        name="keterangan"
                        value="{{ old('keterangan') }}"
                        placeholder="Keterangan foto"
                        class="border rounded p-2 mt-2">

                    @error('keterangan')
                        <p class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <button
                        class="bg-blue-600 text-white p-2 rounded mt-2">
                        Upload Foto
                    </button>

                </form>

            @endif

            {{-- DAFTAR FOTO --}}

            <h3 class="font-bold mt-6">
                Bukti Foto
            </h3>

            @foreach($complaint->attachments as $attachment)

                <div class="mt-3">

                    <img
                        src="{{ asset('storage/' . $attachment->file_path) }}"
                        alt="Bukti kerusakan"
                        class="w-64 rounded">

                    <p>{{ $attachment->keterangan }}</p>

                    @if(
                        $complaint->status === 'pending' &&
                        (
                            $complaint->user_id === auth()->id() ||
                            auth()->user()->role === 'admin'
                        )
                    )

                        <form
                            action="{{ route('attachments.destroy', $attachment) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600">
                                Hapus Foto
                            </button>

                        </form>

                    @endif

                </div>

            @endforeach

            {{-- FORM TANGGAPAN ADMIN --}}

            @if(
                auth()->user()->role === 'admin' &&
                !in_array($complaint->status, ['completed', 'rejected'])
            )

                <div class="mt-8 border-t pt-5">

                    <h3 class="font-bold">
                        Berikan Tanggapan
                    </h3>

                    <form
                        action="{{ route('complaints.responses.store', $complaint) }}"
                        method="POST">

                        @csrf

                        <textarea
                            name="isi_tanggapan"
                            rows="4"
                            class="w-full border rounded p-2 mt-2"
                            required>{{ old('isi_tanggapan') }}</textarea>

                        @error('isi_tanggapan')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                        <button
                            class="bg-blue-600 text-white p-2 rounded mt-2">
                            Kirim Tanggapan
                        </button>

                    </form>

                    {{-- FORM UBAH STATUS --}}

                    <h3 class="font-bold mt-6">
                        Ubah Status Laporan
                    </h3>

                    <form
                        action="{{ route('complaints.status.update', $complaint) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <select
                            name="status"
                            class="border rounded p-2">

                            @foreach([
                                'verified',
                                'processing',
                                'completed',
                                'rejected'
                            ] as $status)

                                <option
                                    value="{{ $status }}"
                                    @selected(old('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>

                            @endforeach

                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                        <button
                            class="bg-green-600 text-white p-2 rounded">
                            Perbarui Status
                        </button>

                    </form>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
