{{-- Glassmorphism Navbar --}}
@php
    $isDarkArea = request()->is('/') || request()->is('profil');
@endphp
<nav x-data="{ mobileOpen: false, scrolled: {{ $isDarkArea ? 'false' : 'true' }}, isDarkArea: {{ $isDarkArea ? 'true' : 'false' }} }"
     @scroll.window="scrolled = (window.scrollY > 20) || !isDarkArea"
     :class="scrolled ? 'glass shadow-lg border-b border-gray-100 dark:border-gray-800' : 'bg-transparent'"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 group">
                @if(!empty($globalSettings['school_logo']))
                    <img src="{{ asset('storage/' . $globalSettings['school_logo']) }}" alt="{{ $globalSettings['school_name'] ?? 'Logo' }}" class="w-10 h-10 rounded-xl object-contain shadow-lg group-hover:scale-105 transition-transform">
                @else
                    <div class="w-10 h-10 rounded-xl bg-primary-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                @endif
                <div>
                    <span class="text-lg font-bold" :class="scrolled ? 'text-gray-900 dark:text-white' : 'text-white'">{{ $globalSettings['school_name'] ?? 'SMP Negeri 1' }}</span>
                    <p class="text-xs" :class="scrolled ? 'text-gray-600 dark:text-gray-300' : 'text-white/90'">{{ $globalSettings['school_slogan'] ?? 'Unggul & Berprestasi' }}</p>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden lg:flex items-center gap-1">
                @php
                    $navItems = [
                        ['url' => '/', 'label' => 'Beranda'],
                        ['url' => '/profil', 'label' => 'Profil', 'children' => [
                            ['url' => '/profil', 'label' => 'Visi & Misi'],
                            ['url' => '/profil/guru', 'label' => 'Guru & Staf'],
                            ['url' => '/profil/ekskul', 'label' => 'Ekstrakurikuler'],
                        ]],
                        ['url' => '/berita', 'label' => 'Berita'],
                        ['url' => '/prestasi', 'label' => 'Prestasi'],
                        ['url' => '/fasilitas', 'label' => 'Fasilitas'],
                        ['url' => '/galeri', 'label' => 'Galeri'],
                        ['url' => '/agenda', 'label' => 'Agenda'],
                        ['url' => '/ppdb', 'label' => 'PPDB', 'highlight' => true],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @if(isset($item['children']))
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                            <a href="{{ $item['url'] }}"
                               class="px-3 py-2 rounded-lg text-sm font-semibold transition-all"
                               :class="scrolled ? 'text-gray-900 hover:text-primary-600 hover:bg-primary-50 dark:text-gray-100' : 'text-white hover:text-white hover:bg-white/10'">
                                {{ $item['label'] }}
                                <svg class="w-3.5 h-3.5 inline ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </a>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="absolute top-full left-0 mt-1 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 py-2">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['url'] }}" class="block px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-100 hover:bg-primary-50 dark:hover:bg-gray-700 hover:text-primary-600">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $item['url'] }}"
                           class="px-3 py-2 rounded-lg text-sm font-semibold transition-all {{ isset($item['highlight']) ? 'btn-accent !py-1.5' : '' }}"
                           :class="scrolled ? '{{ isset($item['highlight']) ? '' : 'text-gray-900 hover:text-primary-600 hover:bg-primary-50 dark:text-gray-100' }}' : '{{ isset($item['highlight']) ? '' : 'text-white hover:text-white hover:bg-white/10' }}'">
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach

                <a href="/login" class="ml-2 btn btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Login
                </a>
            </div>

            {{-- Mobile Toggle --}}
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg" :class="scrolled ? 'text-gray-900 dark:text-white' : 'text-white'">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen" x-transition class="lg:hidden glass border-t border-gray-200 dark:border-gray-700">
        <div class="px-4 py-3 space-y-1">
            @foreach($navItems as $item)
                <a href="{{ $item['url'] }}" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-900 dark:text-gray-100 hover:bg-primary-50 dark:hover:bg-gray-800 hover:text-primary-600">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="/login" class="block btn btn-primary w-full text-center mt-3">Login</a>
        </div>
    </div>
</nav>
