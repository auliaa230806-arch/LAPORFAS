@props(['category'])

<span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
    {{ is_string($category) ? $category : ($category->name ?? $category->nama_kategori ?? 'Kategori') }}
</span>
