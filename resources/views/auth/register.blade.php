<x-guest-layout>

    <div class="mb-7">
        <p class="text-xs font-extrabold uppercase tracking-[.2em] text-[#269347]">
            Mulai berpartisipasi
        </p>

        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#062B5B]">
            Buat akun LAPORFAS
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Daftar untuk menyampaikan aspirasi dan memantau laporan Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                Nama lengkap
            </label>

            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Nama Anda"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                Alamat email
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-bold text-slate-700">
                Kata sandi
            </label>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="Buat kata sandi"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">
                Konfirmasi kata sandi
            </label>

            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0B3D91] focus:ring-[#0B3D91]">

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
                class="mt-2 w-full rounded-xl bg-[#269347] px-5 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#1E7A3A]">
            Buat Akun →
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah terdaftar?
        <a href="{{ route('login') }}"
           class="font-extrabold text-[#0B3D91] hover:text-[#269347]">
            Masuk di sini
        </a>
    </p>

</x-guest-layout>
