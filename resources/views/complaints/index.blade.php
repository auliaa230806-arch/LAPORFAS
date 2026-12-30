<x-app-layout>
    <div class="min-h-screen bg-[#F4F7FA]">

        <section class="bg-[linear-gradient(110deg,#062B5B_0%,#0B3D91_65%,#269347_130%)]">
            <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-200">
                            Transparansi layanan publik
                        </p>
                        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                            Daftar Laporan
                        </h1>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">
                            Telusuri aspirasi dan laporan fasilitas publik.
                            Pantau status serta tindak lanjutnya secara terstruktur.
                        </p>
                    </div>

                    @if(auth()->user()->role === 'masyarakat')
                        <a href="{{ route('complaints.create') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-[#269347] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#1E7A3A]">
                            + Buat Laporan
                        </a>
                    @endif
                </div>

                <div class="mt-8 grid max-w-2xl grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-white/15 bg-white/10 p-4 text-white backdrop-blur">
                        <p class="text-xs text-blue-100">Hasil ditemukan</p>
                        <p class="mt-1 text-2xl font-extrabold">{{ $complaints->total() }}</p>
                    </div>

                    <div class="rounded-xl border border-white/15 bg-white/10 p-4 text-white backdrop-blur">
                        <p class="text-xs text-blue-100">Halaman</p>
                        <p class="mt-1 text-2xl font-extrabold">{{ $complaints->currentPage() }}</p>
                    </div>

                    <div class="col-span-2 rounded-xl border border-white/15 bg-white/10 p-4 text-white backdrop-blur sm:col-span-1">
                        <p class="text-xs text-blue-100">Per halaman</p>
                        <p class="mt-1 text-2xl font-extrabold">{{ $complaints->count() }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-5 py-9 sm:px-8">

            @if(session('success'))
                <x-laporfas.alert type="success" title="Berhasil">
                    {{ session('success') }}
                </x-laporfas.alert>
            @endif

            @if(session('error'))
                <div class="mb-5">
                    <x-laporfas.alert type="error" title="Terjadi kendala">
                        {{ session('error') }}
                    </x-laporfas.alert>
                </div>
            @endif

            @include('profile.partials.laporfas.complaint-filters', [
                'categories' => $categories
            ])

            <div class="mb-5 mt-9 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-[#062B5B]">
                        Laporan terbaru
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi laporan yang tersedia di LAPORFAS.
                    </p>
                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#0B3D91]">
                    {{ $complaints->total() }} laporan
                </span>
            </div>

            @if($complaints->count())
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($complaints as $complaint)
                        <x-laporfas.complaint-card :complaint="$complaint" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $complaints->links() }}
                </div>
            @else
                <x-laporfas.empty-state
                    title="Belum ada laporan yang cocok"
                    description="Coba ubah kata kunci atau filter. Jika Anda menemukan fasilitas publik yang perlu diperbaiki, silakan buat laporan baru."
                />
            @endif

        </div>
    </div>
</x-app-layout>
