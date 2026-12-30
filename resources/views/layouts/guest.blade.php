<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LAPORFAS') }} · Akses Akun</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F7FA] font-sans text-[#1E293B] antialiased">

<div class="grid min-h-screen lg:grid-cols-[.95fr_1.05fr]">

    <aside class="relative hidden overflow-hidden bg-[linear-gradient(145deg,#062B5B_0%,#0B3D91_58%,#269347_130%)] p-12 text-white lg:flex lg:flex-col lg:justify-between">

        <div class="absolute -right-32 top-20 h-[34rem] w-[34rem] rounded-full border border-white/10"></div>
        <div class="absolute -right-12 top-40 h-80 w-80 rounded-full border border-white/10"></div>

        <a href="/" class="relative text-3xl font-extrabold tracking-tight">
            LAPOR<span class="text-[#75E39A]">FAS</span>
            <span class="ml-3 text-[10px] font-bold uppercase tracking-[.25em] text-blue-200">
                Aspirasi Warga
            </span>
        </a>

        <div class="relative max-w-xl py-12">

            <div class="mb-7 flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-3xl">
                ⌖
            </div>

            <p class="text-xs font-extrabold uppercase tracking-[.22em] text-emerald-200">
                Suara Anda berarti
            </p>

            <h1 class="mt-4 text-5xl font-extrabold leading-tight">
                Bersama wujudkan fasilitas publik
                <span class="text-[#75E39A]">lebih baik.</span>
            </h1>

            <p class="mt-6 max-w-lg leading-8 text-blue-100">
                Sampaikan aspirasi, pantau tindak lanjut, dan ikut membangun
                lingkungan yang aman serta nyaman melalui LAPORFAS.
            </p>

            <div class="mt-10 flex flex-wrap gap-3 text-xs font-bold text-blue-100">
                <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2">
                    Pelaporan mudah
                </span>
                <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2">
                    Status transparan
                </span>
                <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2">
                    Riwayat tercatat
                </span>
            </div>
        </div>

        <p class="relative text-xs text-blue-200">
            LAPORFAS · Platform Aspirasi Warga
        </p>
    </aside>

    <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">

        <div class="w-full max-w-lg">

            <div class="mb-8 text-center lg:hidden">
                <a href="/" class="text-3xl font-extrabold text-[#0B3D91]">
                    LAPOR<span class="text-[#269347]">FAS</span>
                </a>
                <p class="mt-2 text-sm text-slate-500">
                    Aspirasi Warga, Perubahan Nyata
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-10">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                Dengan masuk atau mendaftar, Anda dapat mengelola laporan melalui LAPORFAS.
            </p>

        </div>
    </main>
</div>

</body>
</html>
