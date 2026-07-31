<x-app-layout>
    <x-slot name="title">Edit Device</x-slot>

    <div class="mx-auto max-w-xl space-y-6">
        <div class="rounded-xl border border-gray-100 bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Edit Device</h2>
                <x-status-badge :status="$device->status" />
            </div>

            <form method="POST" action="{{ route('devices.update', $device) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                @include('devices.partials.form')

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('devices.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Batal</a>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-6 text-sm text-gray-500">
            <p><span class="font-medium text-gray-700">Nomor:</span> {{ $device->phone_number ?? 'Belum terhubung' }}</p>
            <p class="mt-1"><span class="font-medium text-gray-700">Terakhir terhubung:</span> {{ $device->last_connected_at?->diffForHumans() ?? 'Belum pernah' }}</p>
        </div>
    </div>
</x-app-layout>
