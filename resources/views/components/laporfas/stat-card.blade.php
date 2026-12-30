@props([
    'title' => 'Total',
    'value' => 0,
    'description' => '',
    'icon' => '📊',
    'color' => 'blue',
])

@php
    $colors = [
        'blue' => 'bg-blue-50 text-blue-700',
        'green' => 'bg-green-50 text-green-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'rose' => 'bg-rose-50 text-rose-700',
    ];

    $colorClass = $colors[$color] ?? $colors['blue'];
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">
                {{ $title }}
            </p>

            <h3 class="mt-2 text-3xl font-bold text-slate-800">
                {{ $value }}
            </h3>

            @if($description)
                <p class="mt-2 text-sm text-slate-500">
                    {{ $description }}
                </p>
            @endif
        </div>

        <div class="rounded-xl p-3 text-2xl {{ $colorClass }}">
            {{ $icon }}
        </div>
    </div>
</div>
