@props(['histories'])

<div class="space-y-5">
    @forelse($histories as $history)
        <div class="relative border-l-2 border-blue-200 pl-5">
            <div class="absolute -left-2 top-1 h-4 w-4 rounded-full border-2 border-white bg-blue-600"></div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="font-semibold text-slate-800">
                    {{ $history->status ?? $history->title ?? 'Pembaruan laporan' }}
                </p>

                @if(!empty($history->description))
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $history->description }}
                    </p>
                @endif

                <p class="mt-2 text-xs text-slate-400">
                    {{ optional($history->created_at)->format('d M Y, H:i') }}
                </p>
            </div>
        </div>
    @empty
        <p class="text-sm text-slate-500">
            Belum ada riwayat perubahan laporan.
        </p>
    @endforelse
</div>
