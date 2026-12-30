<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LAPORFAS — Aspirasi Warga, Perubahan Nyata</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F7FA] font-sans text-[#1E293B] antialiased">

<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
        <a href="/" class="text-2xl font-extrabold tracking-tight text-[#0B3D91]">
            LAPOR<span class="text-[#269347]">FAS</span>
            <span class="ml-2 hidden text-[10px] font-bold uppercase tracking-[.22em] text-slate-400 sm:inline">
                Aspirasi Warga
            </span>
        </a>

        <div class="hidden items-center gap-8 text-sm font-bold md:flex">
            <a class="border-b-2 border-[#269347] py-2 text-[#0B3D91]" href="/">
                Beranda
            </a>

            <a class="py-2 text-slate-600 transition hover:text-[#269347]"
               href="{{ route('complaints.index') }}">
                Jelajahi Laporan
            </a>

            @auth
                <a class="rounded-xl bg-[#0B3D91] px-5 py-3 text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#082F70]"
                   href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            @else
                <a class="text-slate-600 hover:text-[#269347]" href="{{ route('login') }}">
                    Masuk
                </a>

                <a class="rounded-xl bg-[#269347] px-5 py-3 text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#1E7A3A]"
                   href="{{ route('register') }}">
                    Daftar Sekarang
                </a>
            @endauth
        </div>

        <button type="button"
                class="rounded-lg border border-slate-200 p-2 text-[#0B3D91] md:hidden"
                data-nav-toggle
                aria-label="Buka menu">
            <svg viewBox="0 0 24 24" class="h-6 w-6"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </nav>

    <div class="hidden border-t border-slate-100 bg-white px-5 py-4 md:hidden"
         data-nav-menu>
        <div class="flex flex-col gap-4 text-sm font-bold">
            <a href="/">Beranda</a>
            <a href="{{ route('complaints.index') }}">Jelajahi Laporan</a>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="text-[#269347]" href="{{ route('register') }}">Daftar Sekarang</a>
            @endauth
        </div>
    </div>
</header>

<main>

    {{-- HERO --}}
    <section class="relative isolate overflow-hidden bg-[linear-gradient(110deg,#062B5B_0%,#0B3D91_55%,#269347_100%)]">
        <div class="absolute -right-24 -top-32 h-[34rem] w-[34rem] rounded-full border border-white/10"></div>
        <div class="absolute -right-8 -top-16 h-[23rem] w-[23rem] rounded-full border border-white/10"></div>
        <div class="absolute bottom-0 right-0 h-64 w-2/3 bg-gradient-to-l from-white/10 to-transparent"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 lg:grid-cols-[1.15fr_.85fr] lg:px-8 lg:py-28">

            <div>
                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[.18em] text-emerald-100 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-[#70E39A]"></span>
                    Platform Aspirasi Warga
                </div>

                <h1 class="max-w-3xl text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Suara Anda,
                    <span class="text-[#75E39A]">Perubahan Nyata</span>
                    untuk Fasilitas Publik.
                </h1>

                <p class="mt-7 max-w-2xl text-base leading-8 text-blue-100 sm:text-lg">
                    Laporkan kerusakan fasilitas umum, pantau tindak lanjutnya,
                    dan ikut membangun lingkungan yang lebih aman, nyaman,
                    serta responsif.
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    @auth
                        @if(auth()->user()->role === 'masyarakat')
                            <a href="{{ route('complaints.create') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#269347] px-6 py-4 font-extrabold text-white shadow-xl transition hover:-translate-y-1 hover:bg-[#1E7A3A]">
                                + Buat Laporan
                            </a>
                        @else
                            <a href="{{ route('complaints.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#269347] px-6 py-4 font-extrabold text-white shadow-xl transition hover:-translate-y-1 hover:bg-[#1E7A3A]">
                                Kelola Laporan
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#269347] px-6 py-4 font-extrabold text-white shadow-xl transition hover:-translate-y-1 hover:bg-[#1E7A3A]">
                            Mulai Melapor →
                        </a>
                    @endauth

                    <a href="{{ route('complaints.index') }}"
                       class="rounded-xl border border-white/40 bg-white/10 px-6 py-4 font-extrabold text-white backdrop-blur transition hover:bg-white hover:text-[#062B5B]">
                        Jelajahi Laporan
                    </a>
                </div>

                <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/20 pt-7 text-sm text-blue-100">
                    <span><b class="text-[#75E39A]">✓</b> Pelaporan terstruktur</span>
                    <span><b class="text-[#75E39A]">✓</b> Status transparan</span>
                    <span><b class="text-[#75E39A]">✓</b> Tindak lanjut tercatat</span>
                </div>
            </div>

            {{-- PANEL ILUSTRASI TANPA GAMBAR EKSTERNAL --}}
            <div class="relative">
                <div class="absolute -inset-5 rounded-[2rem] bg-white/10 blur-2xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] border border-white/20 bg-[#062B5B]/55 p-7 text-white shadow-2xl backdrop-blur-xl sm:p-9">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-200">
                            LAPORFAS / Layanan Publik
                        </span>
                        <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">
                            Terhubung
                        </span>
                    </div>

                    <div class="my-10 grid grid-cols-3 gap-3">
                        <div class="col-span-2 rounded-2xl bg-white/10 p-5">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-[#269347] text-2xl">
                                ⌖
                            </div>
                            <p class="text-2xl font-extrabold">Laporkan</p>
                            <p class="mt-2 text-sm leading-6 text-blue-100">
                                Sampaikan masalah di sekitar Anda dengan detail yang jelas.
                            </p>
                        </div>

                        <div class="flex flex-col justify-between rounded-2xl bg-[#269347] p-4">
                            <span class="text-2xl">✓</span>
                            <span class="text-sm font-extrabold leading-5">Pantau progres</span>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4">
                            <span class="text-2xl">📍</span>
                            <p class="mt-3 text-sm font-bold">Lokasi jelas</p>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4">
                            <span class="text-2xl">🧾</span>
                            <p class="mt-3 text-sm font-bold">Riwayat tercatat</p>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4">
                            <span class="text-2xl">🤝</span>
                            <p class="mt-3 text-sm font-bold">Kolaboratif</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-white/15 bg-white/10 p-4">
                        <p class="text-xs font-semibold text-blue-100">Prinsip layanan</p>
                        <p class="mt-1 font-bold">Terbuka · Terarah · Bertanggung jawab</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MISI DAN MANFAAT --}}
    <section class="mx-auto grid max-w-7xl gap-12 px-5 py-20 lg:grid-cols-[.9fr_1.1fr] lg:px-8">
        <div class="max-w-xl">
            <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#269347]">
                Mengapa LAPORFAS?
            </p>

            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-[#062B5B] sm:text-4xl">
                Perbaikan dimulai dari laporan yang
                <span class="text-[#269347]">didengar.</span>
            </h2>

            <p class="mt-5 leading-8 text-slate-600">
                LAPORFAS menjadi jembatan komunikasi antara masyarakat dan
                pengelola fasilitas publik. Setiap laporan memiliki informasi,
                status, dan riwayat tindak lanjut yang dapat dipantau.
            </p>

            <a href="{{ route('complaints.index') }}"
               class="mt-8 inline-flex items-center gap-2 font-extrabold text-[#0B3D91] hover:text-[#269347]">
                Lihat daftar laporan →
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4">
            @foreach([
                ['✍️', 'Mudah melapor', 'Formulir terarah untuk menyampaikan masalah.', 'blue'],
                ['🔎', 'Mudah mencari', 'Temukan laporan melalui kata kunci dan filter.', 'green'],
                ['📈', 'Pantau progres', 'Perkembangan status terdokumentasi.', 'green'],
                ['🤝', 'Kolaborasi', 'Warga dan admin bergerak bersama.', 'blue'],
            ] as [$icon, $title, $description, $color])
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $color === 'blue' ? 'bg-blue-50' : 'bg-green-50' }} text-2xl">
                        {{ $icon }}
                    </div>
                    <h3 class="mt-5 font-extrabold {{ $color === 'blue' ? 'text-[#0B3D91]' : 'text-[#269347]' }}">
                        {{ $title }}
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        {{ $description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- PANEL DUA WARNA --}}
    <section class="grid overflow-hidden lg:grid-cols-2">
        <div class="bg-[#0B3D91] px-8 py-14 text-white sm:px-14 lg:px-20">
            <p class="text-xs font-extrabold uppercase tracking-[.2em] text-blue-200">
                Untuk masyarakat
            </p>
            <h2 class="mt-4 text-3xl font-extrabold">
                Suarakan masalah di sekitar Anda.
            </h2>
            <p class="mt-4 max-w-lg leading-7 text-blue-100">
                Buat laporan fasilitas publik dengan informasi yang jelas
                agar dapat ditindaklanjuti.
            </p>
            <a href="{{ route('complaints.create') }}"
               class="mt-7 inline-flex rounded-xl bg-white px-5 py-3 font-extrabold text-[#0B3D91] transition hover:bg-blue-50">
                Buat laporan →
            </a>
        </div>

        <div class="bg-[#269347] px-8 py-14 text-white sm:px-14 lg:px-20">
            <p class="text-xs font-extrabold uppercase tracking-[.2em] text-green-100">
                Untuk pengelola
            </p>
            <h2 class="mt-4 text-3xl font-extrabold">
                Tindak lanjut yang transparan.
            </h2>
            <p class="mt-4 max-w-lg leading-7 text-green-50">
                Kelola laporan, berikan tanggapan, dan catat perkembangan
                penanganan fasilitas publik.
            </p>
            <a href="{{ route('login') }}"
               class="mt-7 inline-flex rounded-xl bg-[#062B5B] px-5 py-3 font-extrabold text-white transition hover:bg-[#041f43]">
                Masuk sebagai pengelola →
            </a>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="px-5 py-16 sm:px-8">
        <div class="mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[linear-gradient(110deg,#062B5B_0%,#0B3D91_55%,#269347_100%)] px-7 py-12 text-center text-white shadow-xl sm:px-12">
            <p class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-200">
                Mulai dari lingkungan kita
            </p>
            <h2 class="mx-auto mt-4 max-w-3xl text-3xl font-extrabold sm:text-4xl">
                Fasilitas publik yang lebih baik dimulai dari kepedulian bersama.
            </h2>
            <p class="mx-auto mt-4 max-w-2xl leading-7 text-blue-100">
                Sampaikan aspirasi Anda melalui LAPORFAS dan pantau proses
                penanganannya.
            </p>
            <a href="{{ route('complaints.index') }}"
               class="mt-8 inline-flex rounded-xl bg-white px-6 py-3.5 font-extrabold text-[#0B3D91] transition hover:-translate-y-1 hover:bg-blue-50">
                Jelajahi laporan →
            </a>
        </div>
    </section>

</main>

<footer class="bg-[#062B5B] text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 sm:px-8 md:grid-cols-3">
        <div>
            <a href="/" class="text-2xl font-extrabold">
                LAPOR<span class="text-[#75E39A]">FAS</span>
            </a>
            <p class="mt-4 max-w-sm text-sm leading-7 text-blue-200">
                Platform aspirasi warga untuk membantu menciptakan fasilitas
                publik yang lebih baik, aman, dan nyaman.
            </p>
        </div>

        <div>
            <h3 class="font-extrabold">Navigasi</h3>
            <div class="mt-4 flex flex-col gap-3 text-sm text-blue-200">
                <a href="/" class="hover:text-white">Beranda</a>
                <a href="{{ route('complaints.index') }}" class="hover:text-white">Daftar laporan</a>
                <a href="{{ route('login') }}" class="hover:text-white">Masuk</a>
            </div>
        </div>

        <div>
            <h3 class="font-extrabold">Layanan</h3>
            <p class="mt-4 text-sm leading-7 text-blue-200">
                Aspirasi warga · Pelaporan fasilitas publik · Transparansi tindak lanjut
            </p>
        </div>
    </div>

    <div class="border-t border-white/10 px-5 py-5 text-center text-xs text-blue-200">
        © {{ date('Y') }} LAPORFAS — Aspirasi Warga, Perubahan Nyata.
    </div>
</footer>

</body>
</html>
