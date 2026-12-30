
@props(['complaint'])

@php
    $status = $complaint->status ?? 'pending';

    $statusClasses = [
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'verified' => 'bg-sky-100 text-sky-800 border-sky-200',
        'processing' => 'bg-blue-100 text-blue-900 border-blue-200',
        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
    ];

    $statusLabels = [
        'pending' => 'Menunggu',
        'verified' => 'Terverifikasi',
        'processing' => 'Diproses',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];
@endphp

<article class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">

    <div class="p-5">

        <div class="mb-3 flex items-center justify-between gap-3">

            <span class="rounded-full border px-3 py-1 text-xs font-semibold
                {{ $statusClasses[$status] ?? 'border-slate-200 bg-slate-100 text-slate-700' }}">
                {{ $statusLabels[$status] ?? ucfirst($status) }}
            </span>

            <span class="text-xs text-slate-500">
                {{ $complaint->created_at?->format('d M Y') }}
            </span>

        </div>

        <h3 class="mb-2 text-lg font-bold text-slate-800">
            {{ $complaint->title ?? 'Laporan fasilitas publik' }}
        </h3>

        <p class="mb-3 text-sm text-slate-600">
            {{ $complaint->location ?? 'Lokasi belum tersedia' }}
        </p>

        <div class="mb-4">
            @if ($complaint->category)
                <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800">
                    {{ $complaint->category->name ?? $complaint->category->nama_kategori ?? 'Kategori' }}
                </span>
            @endif
        </div>

        <p class="mb-5 line-clamp-3 text-sm leading-6 text-slate-600">
            {{ $complaint->description ?? $complaint->isi ?? 'Tidak ada deskripsi laporan.' }}
        </p>

        <a
            href="{{ url('/complaints/' . $complaint->id) }}"
            class="inline-flex items-center gap-2 font-semibold text-[#0B3D91] transition hover:text-[#082F70]"
        >
            Lihat Detail
            <span aria-hidden="true">→</span>
        </a>

    </div>

</article>
