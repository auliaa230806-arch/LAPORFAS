@props(['status'])

@php
    $statuses = [
        'pending' => [
            'label' => 'Menunggu',
            'class' => 'bg-amber-100 text-amber-800'
        ],
        'verified' => [
            'label' => 'Terverifikasi',
            'class' => 'bg-sky-100 text-sky-800'
        ],
        'processing' => [
            'label' => 'Diproses',
            'class' => 'bg-blue-100 text-blue-800'
        ],
        'completed' => [
            'label' => 'Selesai',
            'class' => 'bg-emerald-100 text-emerald-800'
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'bg-rose-100 text-rose-800'
        ],
    ];

    $current = $statuses[$status] ?? [
        'label' => ucfirst($status ?? 'Tidak diketahui'),
        'class' => 'bg-slate-100 text-slate-700'
    ];
@endphp

<span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $current['class'] }}">
    {{ $current['label'] }}
</span>
