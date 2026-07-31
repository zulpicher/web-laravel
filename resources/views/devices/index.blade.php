<x-app-layout>
    <x-slot name="title">Devices</x-slot>

    <x-slot name="actions">
        <a href="{{ route('devices.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Device
        </a>
    </x-slot>

    <div
        x-data="qrModal()"
        x-cloak
    >
        {{-- Devices table --}}
        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white">
            @if ($devices->isEmpty())
                <div class="px-6 py-16 text-center">
                    <p class="text-sm text-gray-500">Kamu belum punya device WhatsApp yang terdaftar.</p>
                    <a href="{{ route('devices.create') }}" class="mt-3 inline-block text-sm font-medium text-emerald-600 hover:text-emerald-700">
                        Tambah device pertamamu &rarr;
                    </a>
                </div>
            @else
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs font-medium uppercase tracking-wide text-gray-500">
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Nomor</th>
                            <th class="px-6 py-3">Terakhir Terhubung</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($devices as $device)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $device->name }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-status-badge status="{{ $device->status }}" data-device-status="{{ $device->id }}" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $device->phone_number ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $device->last_connected_at?->diffForHumans() ?? 'Belum pernah' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        @if ($device->status !== 'connected')
                                            <button
                                                @click="openModal({{ $device->id }}, '{{ $device->name }}')"
                                                class="font-medium text-emerald-600 hover:text-emerald-700"
                                            >
                                                Connect
                                            </button>
                                        @else
                                            <span class="text-gray-300">Connect</span>
                                        @endif
                                        <a href="{{ route('devices.edit', $device) }}" class="font-medium text-gray-600 hover:text-gray-900">Edit</a>
                                        <form method="POST" action="{{ route('devices.destroy', $device) }}"
                                              onsubmit="return confirm('Hapus device {{ $device->name }}? Sesi WhatsApp yang tersambung akan terputus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:text-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- QR Modal --}}
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div class="fixed inset-0 bg-gray-900/50" @click="closeModal()"></div>

            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Hubungkan Device</h3>
                        <p class="mt-0.5 text-sm text-gray-500" x-text="deviceName"></p>
                    </div>
                    <button @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 flex flex-col items-center justify-center">
                    <template x-if="statusLabel === 'connected'">
                        <div class="flex h-56 w-56 flex-col items-center justify-center gap-2 rounded-lg bg-emerald-50">
                            <svg class="h-10 w-10 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            <p class="text-sm font-medium text-emerald-700">Berhasil terhubung!</p>
                        </div>
                    </template>

                    <template x-if="statusLabel !== 'connected' && qrImage">
                        <img :src="qrImage" alt="QR Code" class="h-56 w-56 rounded-lg border border-gray-100" />
                    </template>

                    <template x-if="statusLabel !== 'connected' && !qrImage">
                        <div class="flex h-56 w-56 items-center justify-center rounded-lg bg-gray-50">
                            <svg class="h-6 w-6 animate-spin text-gray-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </div>
                    </template>

                    <p class="mt-4 text-center text-sm text-gray-500" x-show="statusLabel !== 'connected'">
                        Buka WhatsApp di HP-mu &rarr; Perangkat Tertaut &rarr; Tautkan Perangkat, lalu scan QR di atas.
                    </p>
                    <p class="mt-2 text-xs text-gray-400" x-text="statusText"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function qrModal() {
            return {
                open: false,
                deviceId: null,
                deviceName: '',
                qrImage: null,
                statusLabel: 'not_started',
                statusText: '',
                pollTimer: null,

                openModal(deviceId, deviceName) {
                    this.deviceId = deviceId;
                    this.deviceName = deviceName;
                    this.qrImage = null;
                    this.statusLabel = 'not_started';
                    this.statusText = 'Memulai koneksi...';
                    this.open = true;
                    this.startConnection();
                },

                closeModal() {
                    this.open = false;
                    clearInterval(this.pollTimer);
                    this.pollTimer = null;
                },

                csrfToken() {
                    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                },

                async startConnection() {
                    try {
                        await fetch(`/devices/${this.deviceId}/connect`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.csrfToken(),
                                'Accept': 'application/json',
                            },
                        });
                    } catch (e) {
                        this.statusText = 'Gagal memulai koneksi. Pastikan wa-engine berjalan.';
                        return;
                    }

                    this.poll();
                    this.pollTimer = setInterval(() => this.poll(), 3000);
                },

                async poll() {
                    try {
                        const statusRes = await fetch(`/devices/${this.deviceId}/status`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const statusData = await statusRes.json();
                        this.statusLabel = statusData.status ?? 'connecting';
                        this.statusText = 'Status: ' + this.statusLabel;

                        if (this.statusLabel === 'connected') {
                            clearInterval(this.pollTimer);
                            this.pollTimer = null;
                            setTimeout(() => window.location.reload(), 1200);
                            return;
                        }

                        if (!this.qrImage) {
                            const qrRes = await fetch(`/devices/${this.deviceId}/qr`, {
                                headers: { 'Accept': 'application/json' },
                            });
                            if (qrRes.ok) {
                                const qrData = await qrRes.json();
                                if (qrData.qr) {
                                    this.qrImage = qrData.qr;
                                }
                            }
                        }
                    } catch (e) {
                        this.statusText = 'Gagal mengambil status. Cek koneksi wa-engine.';
                    }
                },
            };
        }
    </script>
</x-app-layout>
