@props(['status'])

@php
    $map = [
        'connected' => ['bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'bg-emerald-500', 'Terhubung'],
        'connecting' => ['bg-amber-50 text-amber-700 ring-amber-600/20', 'bg-amber-500 animate-pulse', 'Menghubungkan'],
        'disconnected' => ['bg-gray-100 text-gray-600 ring-gray-500/20', 'bg-gray-400', 'Terputus'],
    ];
    [$classes, $dot, $label] = $map[$status] ?? $map['disconnected'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset $classes"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $label }}
</span>
