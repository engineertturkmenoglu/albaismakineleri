<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Alba İş Makineleri') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink-800 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4 bg-ink-950 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px, #fff 1px, transparent 0);background-size:32px 32px;"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3 mb-8">
                <span class="grid place-items-center w-12 h-12 rounded-xl bg-primary-600 text-white font-black text-xl">A</span>
                <span class="leading-tight text-left">
                    <span class="block font-extrabold text-white text-xl">ALBA</span>
                    <span class="block text-xs font-semibold tracking-widest text-ink-400 uppercase">İş Makineleri</span>
                </span>
            </a>

            <div class="relative w-full sm:max-w-md px-6 py-8 bg-white shadow-2xl rounded-2xl">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="relative mt-6 text-sm text-ink-400 hover:text-white transition">← Mağazaya dön</a>
        </div>
    </body>
</html>
