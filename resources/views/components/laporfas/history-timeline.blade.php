@props(['histories'])

<div class="space-y-4">
    @forelse($histories as $history)

        <div class="relative pl-8">

            <span class="absolute left-0 top-1 flex h-6 w-6 items-center justify-center rounded-full bg-blue-100 text-xs font-black text-[#0B3D91]">
                ✓
            </span>

            <span class="absolute bottom-0 left-[11px] top-7 w-px bg-blue-100"></span>

            <div class="rounded-xl border border-slate-200 bg-white p-4">

                <div class="flex flex-wrap items-center gap-2 text-sm font-extrabold text-[#062B5B]">

                    <span>
                        {{ $history->status_lama ? ucfirst($history->status_lama) : 'Laporan dibuat' }}
                    </span>

                    @if($history->status_lama)
                        <span class="text-[#269347]">→</span>
                    @endif

                    <span>
                        {{ ucfirst($history->status_baru) }}
                    </span>

                </div>

                <p class="mt-2 text-xs text-slate-500">
                    {{ $history->waktu?->format('d M Y, H:i') ?? $history->created_at?->format('d M Y, H:i') }}
                </p>

            </div>
        </div>

    @empty

        <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
            Belum ada riwayat perubahan status.
        </div>

    @endforelse
</div>
