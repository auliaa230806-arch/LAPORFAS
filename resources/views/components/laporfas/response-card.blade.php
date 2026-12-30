@props(['response'])

<div class="rounded-xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <p class="font-bold text-slate-800">
                {{ $response->user->name ?? 'Admin' }}
            </p>

            <p class="text-xs text-slate-400">
                {{ optional($response->created_at)->format('d M Y, H:i') }}
            </p>
        </div>

        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
            Respons
        </span>
    </div>

    <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-600">
        {{ $response->message ?? $response->response ?? '-' }}
    </p>
</div>
