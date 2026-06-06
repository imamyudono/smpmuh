<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true', sidebarOpen: true, sidebarMobile: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SMS Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-navy min-h-screen text-gray-900 dark:text-gray-100 antialiased" x-cloak>
    <div class="flex h-screen overflow-hidden">

        {{-- ═══ Sidebar ═══ --}}
        <x-sidebar />

        {{-- ═══ Mobile Sidebar Overlay ═══ --}}
        <div x-show="sidebarMobile" x-transition.opacity @click="sidebarMobile = false"
             class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

        {{-- ═══ Main Area ═══ --}}
        <div class="flex-1 flex flex-col overflow-hidden" :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'">

            {{-- Top Bar --}}
            <header class="h-16 bg-primary-600 dark:bg-navy-light border-b border-primary-700 dark:border-gray-800 flex items-center justify-between px-4 lg:px-6 z-30 sticky top-0 text-white">
                <div class="flex items-center gap-3">
                    {{-- Mobile menu --}}
                    <button @click="sidebarMobile = !sidebarMobile" class="lg:hidden p-2 rounded-lg hover:bg-black/10 dark:hover:bg-gray-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    {{-- Collapse sidebar --}}
                    <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block p-2 rounded-lg hover:bg-black/10 dark:hover:bg-gray-800">
                        <svg class="w-5 h-5 transition-transform" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                    </button>
                    {{-- Breadcrumb --}}
                    <x-breadcrumb inverse="true" />
                </div>

                <div class="flex items-center gap-3">
                    {{-- Dark mode toggle --}}
                    <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" class="p-2 rounded-lg hover:bg-black/10 dark:hover:bg-gray-800">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="darkMode" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zm11.394-5.834a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59z"/></svg>
                    </button>
                    {{-- User dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-black/10 dark:hover:bg-gray-800">
                            @if(auth()->user()->avatar)
                                <img class="w-8 h-8 rounded-full object-cover border border-white/20" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                            @else
                                <div class="w-8 h-8 rounded-full bg-white/20 dark:bg-primary-500 flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                                </div>
                            @endif
                            <span class="hidden md:block text-sm font-medium text-white">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 py-1 z-50 text-gray-900">
                            <a href="{{ route('dashboard.profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-700">Profil Saya</a>
                            <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto p-4 lg:p-6">
                @if(session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if(session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
