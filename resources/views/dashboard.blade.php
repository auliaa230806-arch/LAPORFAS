<x-app-layout>
    <div class="min-h-screen bg-[#F4F7FA]">

        {{-- HERO DASHBOARD --}}
        <section class="relative overflow-hidden bg-[linear-gradient(110deg,#062B5B_0%,#0B3D91_55%,#269347_100%)]">
            <div class="absolute -right-20 -top-28 h-96 w-96 rounded-full border border-white/10"></div>
            <div class="absolute -right-5 -top-12 h-64 w-64 rounded-full border border-white/10"></div>

            <div class="relative mx-auto flex max-w-7xl flex-col gap-7 px-5 py-11 sm:px-8 lg:flex-row lg:items-center lg:justify-between lg:py-14">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-200">
                        Ruang kendali LAPORFAS
                    </p>

                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Halo, {{ auth()->user()->name }} 👋
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">
                        Selamat datang kembali. Pantau laporan fasilitas publik
                        dan lanjutkan aksi untuk lingkungan yang lebih baik.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    @if(auth()->user()->role === 'masyarakat')
                        <a href="{{ route('complaints.create') }}"
                           class="rounded-xl bg-[#269347] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#1E7A3A]">
                            + Buat Laporan
                        </a>
                    @else
                        <a href="{{ route('categories.index') }}"
                           class="rounded-xl bg-[#269347] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#1E7A3A]">
                            Kelola Kategori
                        </a>
                    @endif

                    <a href="{{ route('complaints.index') }}"
                       class="rounded-xl border border-white/40 bg-white/10 px-5 py-3.5 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-[#062B5B]">
                        Lihat Laporan →
                    </a>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-5 py-9 sm:px-8">

            {{-- STATISTIK --}}
            <div class="mb-5 flex items-end justify-between">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[.18em] text-[#269347]">
                        Ringkasan aktivitas
                    </p>
                    <h2 class="mt-1 text-2xl font-extrabold text-[#062B5B]">
                        Statistik laporan
                    </h2>
                </div>

                <span class="hidden text-xs font-semibold text-slate-400 sm:block">
                    Data tersimpan di database
                </span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-laporfas.stat-card
                    title="Total Laporan"
                    :value="$totalLaporan"
                    description="Seluruh laporan yang dapat Anda akses"
                    icon="▤"
                    color="blue"
                />

                <x-laporfas.stat-card
                    title="Menunggu"
                    :value="$totalPending"
                    description="Menanti verifikasi admin"
                    icon="◷"
                    color="amber"
                />

                <x-laporfas.stat-card
                    title="Dalam Proses"
                    :value="$totalProcessing"
                    description="Terverifikasi atau sedang ditangani"
                    icon="↗"
                    color="blue"
                />

                <x-laporfas.stat-card
                    title="Selesai"
                    :value="$totalCompleted"
                    description="Laporan telah dituntaskan"
                    icon="✓"
                    color="green"
                />
            </div>

            {{-- LAPORAN TERBARU DAN AKSI --}}
            <div class="mt-9 grid gap-5 lg:grid-cols-[1.2fr_.8fr]">

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                        <div>
                            <h2 class="font-extrabold text-[#062B5B]">
                                Laporan terbaru
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Lima laporan terakhir yang dapat diakses.
                            </p>
                        </div>

                        <a href="{{ route('complaints.index') }}"
                           class="text-xs font-extrabold text-[#0B3D91] hover:text-[#269347]">
                            Lihat semua →
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($recentComplaints as $complaint)
                            <a href="{{ route('complaints.show', $complaint) }}"
                               class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-slate-50">

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-800">
                                        {{ $complaint->judul }}
                                    </p>

                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $complaint->lokasi }}
                                        ·
                                        {{ $complaint->category->nama_kategori ?? 'Tanpa kategori' }}
                                    </p>
                                </div>

                                <x-laporfas.status-badge :status="$complaint->status" />
                            </a>
                        @empty
                            <div class="p-6">
                                <x-laporfas.empty-state
                                    title="Belum ada laporan"
                                    description="Laporan yang Anda buat atau kelola akan muncul di bagian ini."
                                />
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">

                    <div class="rounded-2xl bg-[#0B3D91] p-6 text-white shadow-lg shadow-blue-950/10">
                        <div class="text-2xl">✍️</div>

                        <h3 class="mt-4 text-xl font-extrabold">
                            Sampaikan aspirasi
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-blue-100">
                            Catat kerusakan fasilitas umum agar dapat ditindaklanjuti.
                        </p>

                        <a class="mt-5 inline-flex rounded-lg bg-white px-4 py-2.5 text-sm font-extrabold text-[#0B3D91] hover:bg-blue-50"
                           href="{{ auth()->user()->role === 'admin' ? route('complaints.index') : route('complaints.create') }}">
                            {{ auth()->user()->role === 'admin' ? 'Pantau laporan' : 'Buat laporan' }} →
                        </a>
                    </div>

                    <div class="rounded-2xl bg-[#269347] p-6 text-white shadow-lg shadow-green-950/10">
                        <div class="text-2xl">📊</div>

                        <h3 class="mt-4 text-xl font-extrabold">
                            Pantau perkembangan
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-green-50">
                            Lihat status dan respons untuk memahami progres penanganan.
                        </p>

                        <a class="mt-5 inline-flex rounded-lg bg-[#062B5B] px-4 py-2.5 text-sm font-extrabold text-white hover:bg-[#041f43]"
                           href="{{ route('complaints.index') }}">
                            Jelajahi laporan →
                        </a>
                    </div>

                </section>
            </div>

            @if(auth()->user()->role === 'admin')
                <p class="mt-5 text-xs text-slate-500">
                    Laporan ditolak:
                    <strong class="text-rose-700">{{ $totalRejected }}</strong>
                </p>
            @endif

        </div>
    </div>
</x-app-layout>
