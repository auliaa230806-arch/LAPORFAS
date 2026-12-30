@props(['response'])

<div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">

    <div class="flex items-start justify-between gap-3">

        <div class="flex items-center gap-3">

            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 font-extrabold text-[#269347]">
                {{ strtoupper(substr($response->user->name ?? 'A', 0, 1)) }}
            </span>

            <div>
                <p class="font-extrabold text-[#062B5B]">
                    {{ $response->user->name ?? 'Admin' }}
                </p>

                <p class="mt-0.5 text-xs text-slate-400">
                    {{ $response->created_at?->format('d M Y · H:i') }}
                </p>
            </div>

        </div>

        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-extrabold text-green-700">
            Tanggapan admin
        </span>

    </div>

    <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">
        {{ $response->isi_tanggapan }}
    </p>

</div>
