<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'WA Panel' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen">

        {{-- Brand panel (desktop only) --}}
        <div class="hidden w-1/2 flex-col justify-between bg-emerald-600 p-10 text-white lg:flex">
            <div class="flex items-center gap-2">
                <x-application-logo class="h-9 w-9" />
                <span class="text-lg font-semibold">WA Panel</span>
            </div>
            <div class="max-w-md">
                <h2 class="text-3xl font-semibold leading-snug">
                    Kelola broadcast WhatsApp-mu dari satu dashboard.
                </h2>
                <p class="mt-4 text-emerald-100">
                    Hubungkan device, atur grup kontak, dan jalankan campaign broadcast dengan kontrol penuh atas kredit dan status pengiriman.
                </p>
            </div>
            <p class="text-sm text-emerald-100/80">&copy; {{ date('Y') }} WA Panel. Built for learning &amp; portfolio.</p>
        </div>

        {{-- Form panel --}}
        <div class="flex w-full flex-col justify-center px-6 py-12 sm:px-10 lg:w-1/2 lg:px-16">
            <div class="mx-auto w-full max-w-sm">
                <div class="mb-8 flex items-center gap-2 lg:hidden">
                    <x-application-logo class="h-8 w-8" />
                    <span class="text-base font-semibold text-gray-900">WA Panel</span>
                </div>

                <div class="rounded-2xl bg-white p-0">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
