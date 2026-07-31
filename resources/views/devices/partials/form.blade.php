<div>
    <x-input-label for="name" value="Nama Device" />
    <x-text-input
        id="name"
        name="name"
        type="text"
        class="mt-1 block w-full"
        :value="old('name', $device->name ?? '')"
        placeholder="Contoh: WA Marketing 1"
        required
        autofocus
    />
    <p class="mt-1.5 text-xs text-gray-500">Nama ini hanya untuk memudahkanmu mengenali device, bukan nomor WhatsApp itu sendiri.</p>
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
