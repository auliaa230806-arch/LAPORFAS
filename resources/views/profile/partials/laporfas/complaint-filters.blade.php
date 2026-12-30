
@props(['categories' => []])

<form
    action="{{ url('/complaints') }}"
    method="GET"
    class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

        {{-- Pencarian judul dan lokasi --}}
        <div class="md:col-span-2">

            <label for="q" class="mb-2 block text-sm font-semibold text-slate-700">
                Cari laporan
            </label>

            <input
                id="q"
                name="q"
                type="search"
                value="{{ request('q') }}"
                placeholder="Masukkan judul atau lokasi..."
                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#0B3D91] focus:ring-2 focus:ring-blue-100"
            >

        </div>

        {{-- Filter kategori --}}
        <div>

            <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">
                Kategori
            </label>

            <select
                id="category_id"
                name="category_id"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm outline-none focus:border-[#0B3D91] focus:ring-2 focus:ring-blue-100"
            >

                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) request('category_id') === (string) $category->id)
                    >
                        {{ $category->name ?? $category->nama_kategori }}
                    </option>
                @endforeach

            </select>

        </div>

        {{-- Filter status --}}
        <div>

            <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                Status
            </label>

            <select
                id="status"
                name="status"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm outline-none focus:border-[#0B3D91] focus:ring-2 focus:ring-blue-100"
            >

                <option value="">Semua Status</option>

                <option value="pending" @selected(request('status') === 'pending')>
                    Menunggu
                </option>

                <option value="verified" @selected(request('status') === 'verified')>
                    Terverifikasi
                </option>

                <option value="processing" @selected(request('status') === 'processing')>
                    Diproses
                </option>

                <option value="completed" @selected(request('status') === 'completed')>
                    Selesai
                </option>

                <option value="rejected" @selected(request('status') === 'rejected')>
                    Ditolak
                </option>

            </select>

        </div>

    </div>

    <div class="mt-4 flex flex-wrap gap-3">

        <button
            type="submit"
            class="rounded-lg bg-[#0B3D91] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#082F70]"
        >
            Cari Laporan
        </button>

        <a
            href="{{ url('/complaints') }}"
            class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            Reset Filter
        </a>

    </div>

</form>
