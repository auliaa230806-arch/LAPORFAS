@props([
    'title' => 'Data belum tersedia',
    'description' => 'Belum ada data yang dapat ditampilkan.',
])

<div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
    <div class="mb-4 text-4xl">📭</div>

    <h3 class="text-lg font-bold text-slate-800">
        {{ $title }}
    </h3>

    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
        {{ $description }}
    </p>
</div>
