<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="space-y-6">

        {{-- Stat cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-gray-100 bg-white p-5">
                <p class="text-sm text-gray-500">Total Device</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $stats['total_devices'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-100 bg-white p-5">
                <p class="text-sm text-gray-500">Device Online</p>
                <p class="mt-2 text-2xl font-semibold text-emerald-600">{{ $stats['online_devices'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-100 bg-white p-5">
                <p class="text-sm text-gray-500">Device Offline</p>
                <p class="mt-2 text-2xl font-semibold text-gray-400">{{ $stats['offline_devices'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-100 bg-white p-5">
                <p class="text-sm text-gray-500">Campaign Aktif</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $stats['active_campaigns'] }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-5">
            <p class="text-sm text-gray-500">Total Pesan Terkirim (semua campaign)</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['total_messages']) }}</p>
        </div>

        {{-- Recent devices --}}
        <div class="rounded-xl border border-gray-100 bg-white">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-gray-900">Device Terbaru</h2>
                <a href="{{ route('devices.index') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat semua &rarr;</a>
            </div>

            @if ($recentDevices->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-gray-500">
                    Belum ada device. <a href="{{ route('devices.create') }}" class="text-emerald-600 font-medium">Tambah device pertamamu</a>.
                </div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($recentDevices as $device)
                        <li class="flex items-center justify-between px-5 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $device->name }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $device->phone_number ?? 'Belum terhubung' }}</p>
                            </div>
                            <x-status-badge :status="$device->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
