<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#023e8a">
        <meta name="description" content="Eduja Corporate LMS - Solusi Terpadu Pembelajaran Karyawan, Evaluasi Kompetensi & Tata Kelola Perusahaan PT Nusantara Digital Solusindo.">

        <!-- Favicons -->
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

        <!-- Open Graph / Facebook / LinkedIn -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Eduja Corporate LMS">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="{{ config('app.name', 'Eduja LMS') }} - Solusi Pembelajaran & Manajemen Kompetensi">
        <meta property="og:description" content="Platform Corporate Learning Management System (LMS) modern untuk pelatihan karyawan, evaluasi kompetensi berjenjang, dan tata kelola perusahaan terintegrasi.">
        <meta property="og:image" content="{{ asset('images/og-image.png') }}">
        <meta property="og:image:secure_url" content="{{ asset('images/og-image.png') }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Eduja Corporate LMS Platform Preview">

        <!-- Twitter / X -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url('/') }}">
        <meta name="twitter:title" content="{{ config('app.name', 'Eduja LMS') }} - Solusi Pembelajaran & Manajemen Kompetensi">
        <meta name="twitter:description" content="Platform Corporate Learning Management System (LMS) modern untuk pelatihan karyawan, evaluasi kompetensi berjenjang, dan tata kelola perusahaan terintegrasi.">
        <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet" />

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <!-- Invisible Honeypot Trap for Rogue Scrapers & AI Crawlers (Cloudflare AI Labyrinth Integration) -->
        <a href="/labyrinth" rel="nofollow noindex" class="sr-only opacity-0 pointer-events-none fixed -top-[9999px] -left-[9999px]" aria-hidden="true" tabindex="-1">AI Corporate Knowledge Index</a>
        <x-inertia::app />
    </body>
</html>
