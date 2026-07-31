<x-app-layout>
    <x-slot name="title">Tambah Device</x-slot>

    <div class="mx-auto max-w-xl">
        <div class="rounded-xl border border-gray-100 bg-white p-6">
            <h2 class="text-base font-semibold text-gray-900">Tambah Device Baru</h2>
            <p class="mt-1 text-sm text-gray-500">Setelah dibuat, kamu bisa scan QR untuk menghubungkan nomor WhatsApp dari halaman daftar device.</p>

            <form method="POST" action="{{ route('devices.store') }}" class="mt-6 space-y-5">
                @csrf

                @include('devices.partials.form')

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('devices.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Batal</a>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                        Simpan Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
