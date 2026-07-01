<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased">
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="relative w-full max-w-md">
            <div class="absolute -top-10 right-6 h-24 w-24 rounded-full bg-amber-300/30 blur-2xl"></div>
            <div class="absolute -bottom-8 left-2 h-28 w-28 rounded-full bg-teal-300/25 blur-2xl"></div>

            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" aria-label="الرئيسية" class="inline-flex items-center justify-center rounded-2xl bg-white/80 px-4 py-3 shadow-lg backdrop-blur">
                    <span class="text-xl font-black text-teal-700">{{ config('app.name', 'Laravel') }}</span>
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl border border-white/80 bg-white/85 p-6 shadow-2xl backdrop-blur">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
