<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $globalSettings['school_name'] ?? 'SMP Negeri 1') — {{ $globalSettings['school_slogan'] ?? 'Sekolah Unggul & Berprestasi' }}</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi ' . ($globalSettings['school_name'] ?? 'SMP Negeri 1') . ' — Informasi akademik, PPDB, berita, dan profil sekolah.')">

    @if(!empty($globalSettings['school_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $globalSettings['school_favicon']) }}" type="image/png">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-navy text-gray-900 dark:text-gray-100 min-h-screen flex flex-col" x-cloak>

    {{-- ═══ Navbar ═══ --}}
    <x-navbar />

    {{-- ═══ Main Content ═══ --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ═══ Footer ═══ --}}
    <x-footer />

    @stack('scripts')
</body>
</html>
