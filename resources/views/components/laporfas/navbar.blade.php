<nav class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 lg:px-8">

        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[linear-gradient(135deg,#0B3D91,#269347)] text-lg font-black text-white shadow-md">
                L
            </span>

            <span>
                <span class="block text-xl font-extrabold leading-none tracking-tight text-[#0B3D91]">
                    LAPOR<span class="text-[#269347]">FAS</span>
                </span>
                <span class="mt-1 block text-[9px] font-extrabold uppercase tracking-[.2em] text-slate-400">
                    Aspirasi Warga
                </span>
            </span>
        </a>

        <div class="hidden items-center gap-1 md:flex">

            <a href="{{ route('dashboard') }}"
               class="rounded-lg px-4 py-2.5 text-sm font-bold transition
               {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-[#0B3D91] after:mt-2 after:block after:h-0.5 after:bg-[#269347]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#269347]' }}">
                Dashboard
            </a>

            <a href="{{ route('complaints.index') }}"
               class="rounded-lg px-4 py-2.5 text-sm font-bold transition
               {{ request()->routeIs('complaints.*') ? 'bg-blue-50 text-[#0B3D91]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#269347]' }}">
                Laporan
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('categories.index') }}"
                   class="rounded-lg px-4 py-2.5 text-sm font-bold transition
                   {{ request()->routeIs('categories.*') ? 'bg-green-50 text-[#269347]' : 'text-slate-600 hover:bg-slate-50 hover:text-[#269347]' }}">
                    Kategori
                </a>
            @endif

            <div class="mx-3 h-8 w-px bg-slate-200"></div>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50 hover:text-[#0B3D91]">

                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-extrabold text-[#0B3D91]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>

                {{ auth()->user()->name }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="ml-1 rounded-xl border border-rose-100 px-3.5 py-2.5 text-xs font-extrabold text-rose-600 transition hover:bg-rose-50">
                    Keluar
                </button>
            </form>

        </div>

        <button type="button"
                data-nav-toggle
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                class="rounded-xl border border-slate-200 p-2.5 text-[#0B3D91] md:hidden">

            <svg class="h-5 w-5" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

    </div>

    {{-- MENU MOBILE --}}
    <div data-nav-menu class="hidden border-t border-slate-100 bg-white px-5 py-4 md:hidden">
        <div class="flex flex-col gap-1 text-sm font-bold">

            <a class="rounded-lg px-3 py-3 hover:bg-blue-50"
               href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a class="rounded-lg px-3 py-3 hover:bg-blue-50"
               href="{{ route('complaints.index') }}">
                Laporan
            </a>

            @if(auth()->user()->role === 'admin')
                <a class="rounded-lg px-3 py-3 hover:bg-green-50"
                   href="{{ route('categories.index') }}">
                    Kategori
                </a>
            @endif

            <a class="rounded-lg px-3 py-3 hover:bg-blue-50"
               href="{{ route('profile.edit') }}">
                Profil · {{ auth()->user()->name }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                @csrf

                <button type="submit" class="font-extrabold text-rose-600">
                    Keluar dari akun →
                </button>
            </form>

        </div>
    </div>
</nav>
