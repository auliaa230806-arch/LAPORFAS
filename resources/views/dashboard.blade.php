<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mt-4">
    <x-laporfas.stat-card
        title="Total Laporan"
        :value="$totalLaporan ?? 0"
        icon="📋"
        color="blue"
    />

    <x-laporfas.stat-card
        title="Menunggu"
        :value="$totalPending ?? 0"
        icon="⏳"
        color="amber"
    />

    <x-laporfas.stat-card
        title="Diproses"
        :value="$totalProcessing ?? 0"
        icon="⚙️"
        color="blue"
    />

    <x-laporfas.stat-card
        title="Selesai"
        :value="$totalCompleted ?? 0"
        icon="✅"
        color="green"
    />
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
