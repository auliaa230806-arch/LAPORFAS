
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LAPORFAS - Aspirasi Warga</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F7FA] text-slate-800">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white">

        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">

            <a href="/" class="text-2xl font-extrabold tracking-tight text-[#0B3D91]">
                LAPOR<span class="text-[#269347]">FAS</span>
            </a>

            <div class="flex items-center gap-3">

                <a
                    href="{{ url('/complaints') }}"
                    class="hidden text-sm font-semibold text-slate-600 hover:text-[#269347] sm:inline"
                >
                    Lihat Laporan
                </a>

                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="rounded-lg bg-[#0B3D91] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#082F70]"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg bg-[#0B3D91] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#082F70]"
                    >
                        Masuk
                    </a>
                @endauth

            </div>

        </nav>

    </header>


    {{-- HERO --}}
    <section class="relative overflow-hidden bg-[#062B5B]">

        <div class="absolute inset-0 bg-gradient-to-r from-[#062B5B]/95 via-[#062B5B]/90 to-[#0B3D91]/75"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 py-20 md:grid-cols-2 md:py-28">

            <div>

                <span class="mb-5 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-white">
                    Layanan Aspirasi Warga
                </span>

                <h1 class="max-w-2xl text-4xl font-extrabold leading-tight text-white md:text-6xl">
                    Laporkan Kerusakan,
                    <span class="text-[#269347]">Bangun Fasilitas</span>
                    Lebih Baik.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-8 text-blue-100 md:text-lg">
                    LAPORFAS membantu masyarakat menyampaikan pengaduan
                    fasilitas publik agar dapat ditindaklanjuti secara
                    terarah, transparan, dan bertanggung jawab.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    @auth
                        <a
                            href="{{ url('/complaints/create') }}"
                            class="rounded-lg bg-[#269347] px-6 py-3.5 font-bold text-white transition hover:bg-[#1E7A3A]"
                        >
                            Buat Laporan
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg bg-[#269347] px-6 py-3.5 font-bold text-white transition hover:bg-[#1E7A3A]"
                        >
                            Masuk untuk Melapor
                        </a>
                    @endauth

                    <a
                        href="{{ url('/complaints') }}"
                        class="rounded-lg border border-white/70 px-6 py-3.5 font-bold text-white transition hover:bg-white hover:text-[#062B5B]"
                    >
                        Lihat Laporan
                    </a>

                </div>

            </div>

            <div class="rounded-3xl border border-white/20 bg-white/10 p-8 text-white shadow-2xl backdrop-blur-sm">

                <div class="mb-6 text-5xl">🏙️</div>

                <h2 class="text-2xl font-bold">
                    Suara Warga, Perubahan Nyata
                </h2>

                <p class="mt-4 leading-7 text-blue-100">
                    Laporkan masalah fasilitas umum seperti jalan rusak,
                    lampu jalan, drainase, kebersihan, dan fasilitas publik lainnya.
                </p>

                <div class="mt-7 border-t border-white/20 pt-6">

                    <p class="text-sm font-semibold text-[#7BE49B]">
                        LAPORFAS
                    </p>

                    <p class="mt-1 text-sm text-blue-100">
                        Aspirasi warga untuk fasilitas publik yang lebih baik.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- MISI DAN MANFAAT --}}
    <section class="mx-auto grid max-w-7xl gap-10 px-5 py-16 md:grid-cols-2 md:py-20">

        <div>

            <span class="font-bold uppercase tracking-wider text-[#269347]">
                Tentang LAPORFAS
            </span>

            <h2 class="mt-3 text-3xl font-extrabold text-[#062B5B]">
                Pelaporan fasilitas publik yang mudah dan transparan.
            </h2>

            <p class="mt-5 leading-8 text-slate-600">
                LAPORFAS menyediakan sarana bagi masyarakat untuk
                mengajukan laporan kerusakan fasilitas publik dan
                memantau perkembangan penanganannya.
            </p>

            <ul class="mt-6 space-y-4">

                <li class="flex gap-3">
                    <span class="font-bold text-[#269347]">✓</span>
                    <span>Pengajuan laporan secara terstruktur.</span>
                </li>

                <li class="flex gap-3">
                    <span class="font-bold text-[#269347]">✓</span>
                    <span>Pencarian dan filter laporan.</span>
                </li>

                <li class="flex gap-3">
                    <span class="font-bold text-[#269347]">✓</span>
                    <span>Pemantauan status dan tanggapan admin.</span>
                </li>

                <li class="flex gap-3">
                    <span class="font-bold text-[#269347]">✓</span>
                    <span>Riwayat perubahan status laporan.</span>
                </li>

            </ul>

        </div>


        {{-- KARTU MANFAAT --}}
        <div class="grid grid-cols-2 gap-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl">📝</div>
                <h3 class="mt-4 font-bold text-[#0B3D91]">Pengajuan</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Sampaikan laporan fasilitas publik.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl">🔎</div>
                <h3 class="mt-4 font-bold text-[#0B3D91]">Pencarian</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Temukan laporan berdasarkan kata kunci.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl">📊</div>
                <h3 class="mt-4 font-bold text-[#0B3D91]">Pemantauan</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Pantau perkembangan penanganan.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl">🤝</div>
                <h3 class="mt-4 font-bold text-[#269347]">Kolaborasi</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Masyarakat dan admin bekerja bersama.
                </p>
            </div>

        </div>

    </section>


    {{-- SPLIT BANNER --}}
    <section class="grid md:grid-cols-2">

        <div class="bg-[#0B3D91] px-6 py-14 text-white md:px-12">

            <div class="mx-auto max-w-xl">

                <span class="font-bold text-blue-200">
                    UNTUK MASYARAKAT
                </span>

                <h2 class="mt-4 text-3xl font-extrabold">
                    Sampaikan aspirasi Anda.
                </h2>

                <p class="mt-4 leading-7 text-blue-100">
                    Buat laporan kerusakan fasilitas publik dan
                    sertakan informasi yang jelas agar dapat ditindaklanjuti.
                </p>

                <a
                    href="{{ route('login') }}"
                    class="mt-7 inline-block rounded-lg bg-white px-6 py-3 font-bold text-[#0B3D91] hover:bg-blue-50"
                >
                    Mulai Melapor
                </a>

            </div>

        </div>


        <div class="bg-[#269347] px-6 py-14 text-white md:px-12">

            <div class="mx-auto max-w-xl">

                <span class="font-bold text-green-100">
                    LAYANAN LAPORFAS
                </span>

                <h2 class="mt-4 text-3xl font-extrabold">
                    Bersama menjaga fasilitas publik.
                </h2>

                <p class="mt-4 leading-7 text-green-50">
                    Laporan yang masuk dapat diperiksa, ditanggapi,
                    dan dipantau sesuai kewenangan admin.
                </p>

                <a
                    href="{{ url('/complaints') }}"
                    class="mt-7 inline-block rounded-lg bg-white px-6 py-3 font-bold text-[#269347] hover:bg-green-50"
                >
                    Jelajahi Laporan
                </a>

            </div>

        </div>

    </section>


    {{-- CTA --}}
    <section class="bg-gradient-to-r from-[#0B3D91] to-[#269347] px-5 py-14 text-center text-white">

        <h2 class="text-3xl font-extrabold">
            Mari wujudkan fasilitas publik yang lebih baik.
        </h2>

        <p class="mx-auto mt-4 max-w-2xl leading-7 text-white/90">
            Setiap laporan adalah langkah awal menuju lingkungan
            yang lebih aman, nyaman, dan terawat.
        </p>

        <a
            href="{{ url('/complaints') }}"
            class="mt-7 inline-block rounded-lg bg-white px-7 py-3.5 font-bold text-[#0B3D91] hover:bg-blue-50"
        >
            Lihat Daftar Laporan
        </a>

    </section>


    {{-- FOOTER --}}
    <footer class="bg-[#062B5B] px-5 py-12 text-white">

        <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-3">

            <div>

                <h2 class="text-2xl font-extrabold">
                    LAPOR<span class="text-[#269347]">FAS</span>
                </h2>

                <p class="mt-4 max-w-sm text-sm leading-7 text-blue-100">
                    Sistem informasi pelaporan kerusakan fasilitas
                    umum berbasis web untuk mendukung aspirasi warga.
                </p>

            </div>

            <div>

                <h3 class="font-bold">Tautan Cepat</h3>

                <ul class="mt-4 space-y-3 text-sm text-blue-100">

                    <li>
                        <a href="/" class="hover:text-[#7BE49B]">Beranda</a>
                    </li>

                    <li>
                        <a href="{{ url('/complaints') }}" class="hover:text-[#7BE49B]">
                            Daftar Laporan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login') }}" class="hover:text-[#7BE49B]">
                            Masuk
                        </a>
                    </li>

                </ul>

            </div>

            <div>

                <h3 class="font-bold">Informasi Aplikasi</h3>

                <p class="mt-4 text-sm leading-7 text-blue-100">
                    LAPORFAS<br>
                    Studi Kasus #5 — Aspirasi Warga<br>
                    Universitas Mega Buana Palopo
                </p>

            </div>

        </div>

        <div class="mx-auto mt-10 max-w-7xl border-t border-white/20 pt-6 text-center text-sm text-blue-200">

            © {{ date('Y') }} LAPORFAS. Dikembangkan untuk proyek UAS IT23310.

        </div>

    </footer>

</body>
</html>
