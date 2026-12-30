<x-guest-layout>

    <div class="mb-8">
        <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#269347]">
            Selamat datang kembali
        </p>

        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#062B5B]">
            Masuk ke akun Anda
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Lanjutkan memantau laporan dan aspirasi fasilitas publik.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                Alamat email
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="block text-sm font-bold text-slate-700">
                    Kata sandi
                </label>

                @if(Route::has('password.request'))
                    <a class="text-xs font-bold text-[#0B3D91] hover:text-[#269347]"
                       href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox"
                   name="remember"
                   class="rounded border-slate-300 text-[#0B3D91] focus:ring-[#0B3D91]">
            Ingat saya
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-[#0B3D91] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#082F70]">
            Masuk ke LAPORFAS →
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Belum memiliki akun?
        <a href="{{ route('register') }}"
           class="font-extrabold text-[#269347] hover:text-[#1E7A3A]">
            Daftar sekarang
        </a>
    </p>

</x-guest-layout>
