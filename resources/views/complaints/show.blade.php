<x-app-layout>
    <div class="min-h-screen bg-[#F4F7FA]">

        <section class="bg-[linear-gradient(110deg,#062B5B_0%,#0B3D91_65%,#269347_130%)]">
            <div class="mx-auto max-w-7xl px-5 py-9 sm:px-8">

                <a href="{{ route('complaints.index') }}"
                   class="text-sm font-bold text-blue-100 hover:text-white">
                    ← Kembali ke daftar laporan
                </a>

                <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-200">
                            Detail pengaduan fasilitas publik
                        </p>

                        <h1 class="mt-2 max-w-3xl text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                            {{ $complaint->judul }}
                        </h1>

                        <p class="mt-3 text-sm text-blue-100">
                            Dikirim {{ $complaint->created_at?->format('d M Y, H:i') }}
                            · {{ $complaint->lokasi }}
                        </p>
                    </div>

                    <x-laporfas.status-badge :status="$complaint->status" />
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8">

            {{-- FLASH MESSAGE --}}
            @if(session('success'))
                <div class="mb-5">
                    <x-laporfas.alert type="success" title="Berhasil">
                        {{ session('success') }}
                    </x-laporfas.alert>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5">
                    <x-laporfas.alert type="error" title="Terjadi kendala">
                        {{ session('error') }}
                    </x-laporfas.alert>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5">
                    <x-laporfas.alert type="error" title="Periksa kembali input Anda">
                        {{ $errors->first() }}
                    </x-laporfas.alert>
                </div>
            @endif

            {{-- PENANDA STATUS FINAL --}}
            @if(in_array($complaint->status, ['completed', 'rejected']))
                <div class="mb-6">
                    <x-laporfas.alert type="warning" title="Laporan sudah berstatus final">
                        Status
                        <strong>
                            {{ $complaint->status === 'completed' ? 'Selesai' : 'Ditolak' }}
                        </strong>
                        merupakan status akhir. Perubahan status dan pengunggahan
                        bukti tidak tersedia lagi.
                    </x-laporfas.alert>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1.2fr_.8fr]">

                <div class="space-y-6">

                    {{-- INFORMASI LAPORAN --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-[#0B3D91]">
                                ▤
                            </span>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Informasi laporan
                                </p>
                                <h2 class="text-xl font-extrabold text-[#062B5B]">
                                    Ringkasan pengaduan
                                </h2>
                            </div>
                        </div>

                        <div class="mt-7 grid gap-5 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Kategori
                                </p>

                                <div class="mt-2">
                                    <x-laporfas.category-badge :category="$complaint->category" />
                                </div>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Pelapor
                                </p>

                                <p class="mt-2 font-bold text-slate-700">
                                    {{ $complaint->user->name }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Lokasi
                                </p>

                                <p class="mt-2 font-semibold text-slate-700">
                                    📍 {{ $complaint->lokasi }}
                                </p>
                            </div>

                        </div>

                        <div class="mt-6 border-t border-slate-100 pt-6">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Deskripsi
                            </p>

                            <p class="mt-3 whitespace-pre-line text-sm leading-8 text-slate-600">
                                {{ $complaint->isi }}
                            </p>
                        </div>

                    </section>

                    {{-- FOTO BUKTI --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Dokumentasi
                                </p>

                                <h2 class="mt-1 text-xl font-extrabold text-[#062B5B]">
                                    Foto bukti
                                </h2>
                            </div>

                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-[#0B3D91]">
                                {{ $complaint->attachments->count() }} foto
                            </span>
                        </div>

                        @if($complaint->attachments->isNotEmpty())

                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                @foreach($complaint->attachments as $attachment)

                                    <figure class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">

                                        <a href="{{ asset('storage/' . $attachment->file_path) }}"
                                           target="_blank"
                                           rel="noopener">

                                            <img src="{{ asset('storage/' . $attachment->file_path) }}"
                                                 alt="Bukti laporan: {{ $attachment->keterangan ?: $complaint->judul }}"
                                                 loading="lazy"
                                                 class="h-52 w-full object-cover transition hover:scale-[1.02]">
                                        </a>

                                        <figcaption class="p-3 text-sm text-slate-600">
                                            {{ $attachment->keterangan ?: 'Dokumentasi laporan' }}
                                        </figcaption>

                                        @if(
                                            $complaint->status === 'pending' &&
                                            (
                                                $complaint->user_id === auth()->id() ||
                                                auth()->user()->role === 'admin'
                                            )
                                        )
                                            <form action="{{ route('attachments.destroy', $attachment) }}"
                                                  method="POST"
                                                  class="px-3 pb-3"
                                                  data-confirm="Hapus foto bukti ini?">

                                                @csrf
                                                @method('DELETE')

                                                <button class="text-xs font-bold text-rose-600 hover:text-rose-800">
                                                    Hapus foto
                                                </button>
                                            </form>
                                        @endif

                                    </figure>

                                @endforeach

                            </div>

                        @else

                            <div class="mt-5">
                                <x-laporfas.empty-state
                                    title="Belum ada foto bukti"
                                    description="Foto pendukung akan muncul di sini setelah diunggah."
                                />
                            </div>

                        @endif

                        {{-- FORM UPLOAD HANYA SAAT PENDING --}}
                        @if(
                            $complaint->status === 'pending' &&
                            (
                                $complaint->user_id === auth()->id() ||
                                auth()->user()->role === 'admin'
                            )
                        )

                            <form action="{{ route('complaints.attachments.store', $complaint) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="mt-6 rounded-xl border border-dashed border-blue-200 bg-blue-50/50 p-4"
                                  data-loading-form>

                                @csrf

                                <h3 class="font-extrabold text-[#062B5B]">
                                    Tambah foto bukti
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Format JPG, JPEG, atau PNG · Maksimal 2 MB.
                                </p>

                                <input type="file"
                                       name="foto"
                                       accept=".jpg,.jpeg,.png"
                                       required
                                       class="mt-4 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#0B3D91] file:px-4 file:py-2 file:font-bold file:text-white">

                                @error('foto')
                                    <p class="mt-1 text-xs text-rose-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <input type="text"
                                       name="keterangan"
                                       value="{{ old('keterangan') }}"
                                       placeholder="Keterangan foto (opsional)"
                                       class="mt-3 w-full rounded-lg border-slate-200 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

                                <button data-loading-button
                                        class="mt-3 rounded-lg bg-[#0B3D91] px-4 py-2.5 text-sm font-extrabold text-white hover:bg-[#082F70]">
                                    Unggah foto
                                </button>

                            </form>

                        @endif

                    </section>

                </div>

                <aside class="space-y-6">

                    {{-- RIWAYAT STATUS --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Perjalanan laporan
                        </p>

                        <h2 class="mb-5 mt-1 text-xl font-extrabold text-[#062B5B]">
                            Riwayat status
                        </h2>

                        <x-laporfas.history-timeline :histories="$complaint->logs" />

                    </section>

                    {{-- TANGGAPAN ADMIN --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        <div class="mb-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Komunikasi
                            </p>

                            <h2 class="mt-1 text-xl font-extrabold text-[#062B5B]">
                                Tanggapan admin
                            </h2>
                        </div>

                        <div class="space-y-3">

                            @forelse($complaint->responses as $response)

                                <x-laporfas.response-card :response="$response" />

                            @empty

                                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                                    Belum ada tanggapan dari admin.
                                </p>

                            @endforelse

                        </div>

                    </section>

                    {{-- PANEL ADMIN --}}
                    @if(
                        auth()->user()->role === 'admin' &&
                        !in_array($complaint->status, ['completed', 'rejected'])
                    )

                        <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

                            <p class="text-xs font-bold uppercase tracking-wider text-[#269347]">
                                Panel admin
                            </p>

                            <h2 class="mt-1 text-xl font-extrabold text-[#062B5B]">
                                Tindak lanjut laporan
                            </h2>

                            {{-- TANGGAPAN --}}
                            <form action="{{ route('complaints.responses.store', $complaint) }}"
                                  method="POST"
                                  class="mt-5"
                                  data-loading-form>

                                @csrf

                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Tulis tanggapan
                                </label>

                                <textarea name="isi_tanggapan"
                                          rows="4"
                                          required
                                          class="w-full rounded-xl border-slate-200 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]"
                                          placeholder="Tuliskan informasi tindak lanjut...">{{ old('isi_tanggapan') }}</textarea>

                                @error('isi_tanggapan')
                                    <p class="mt-1 text-xs text-rose-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <button data-loading-button
                                        class="mt-3 w-full rounded-xl bg-[#0B3D91] px-4 py-3 text-sm font-extrabold text-white hover:bg-[#082F70]">
                                    Kirim tanggapan
                                </button>

                            </form>

                            {{-- UPDATE STATUS --}}
                            <form action="{{ route('complaints.status.update', $complaint) }}"
                                  method="POST"
                                  class="mt-6 border-t border-slate-100 pt-5"
                                  data-confirm="Pastikan status baru sudah benar.">

                                @csrf
                                @method('PATCH')

                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Perbarui status
                                </label>

                                <select name="status"
                                        class="w-full rounded-xl border-slate-200 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

                                    @foreach([
                                        'verified' => 'Terverifikasi',
                                        'processing' => 'Diproses',
                                        'completed' => 'Selesai',
                                        'rejected' => 'Ditolak'
                                    ] as $value => $label)

                                        <option value="{{ $value }}" @selected(old('status') === $value)>
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('status')
                                    <p class="mt-1 text-xs text-rose-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <button class="mt-3 w-full rounded-xl bg-[#269347] px-4 py-3 text-sm font-extrabold text-white hover:bg-[#1E7A3A]">
                                    Simpan status
                                </button>

                            </form>

                        </section>

                    @endif

                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
