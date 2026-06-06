{{-- Dashboard Sidebar --}}
@php
    $user = auth()->user();
    $menus = [
        ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard', 'url' => '/dashboard', 'roles' => '*'],
    ];

    if ($user && ($user->hasRole(['superadmin', 'kepala_sekolah', 'guru']))) {
        $menus = array_merge($menus, [
            ['type' => 'divider', 'label' => 'Akademik'],
            ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Siswa', 'url' => '/dashboard/students', 'roles' => '*'],
            ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Tahun Ajaran', 'url' => '/dashboard/academic/years', 'roles' => '*'],
            ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Kelas', 'url' => '/dashboard/academic/classes', 'roles' => '*'],
            ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'label' => 'Mata Pelajaran', 'url' => '/dashboard/academic/subjects', 'roles' => '*'],
            ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Jadwal', 'url' => '/dashboard/schedules', 'roles' => '*'],
            ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'label' => 'Nilai', 'url' => '/dashboard/grades', 'roles' => '*'],
            ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Presensi', 'url' => '/dashboard/attendance', 'roles' => '*'],
            ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Rapor', 'url' => '/dashboard/report-cards', 'roles' => '*'],
        ]);
    }
    
    if ($user && ($user->hasRole(['superadmin', 'kepala_sekolah']))) {
        $menus = array_merge($menus, [
            ['type' => 'divider', 'label' => 'Website CMS'],
            ['icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z', 'label' => 'Berita', 'url' => '/dashboard/cms/posts', 'roles' => '*'],
            ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'label' => 'Guru & Staf', 'url' => '/dashboard/cms/teachers', 'roles' => '*'],
            ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Fasilitas', 'url' => '/dashboard/cms/facilities', 'roles' => '*'],
            ['icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'label' => 'Prestasi', 'url' => '/dashboard/cms/achievements', 'roles' => '*'],
            ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Agenda', 'url' => '/dashboard/cms/agendas', 'roles' => '*'],
            ['icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Galeri', 'url' => '/dashboard/cms/galleries', 'roles' => '*'],
            ['icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'label' => 'Download', 'url' => '/dashboard/cms/downloads', 'roles' => '*'],
            ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945', 'label' => 'Ekskul', 'url' => '/dashboard/cms/extracurriculars', 'roles' => '*'],
        ]);
    }

    if ($user && ($user->hasRole(['superadmin']))) {
        $menus = array_merge($menus, [
            ['type' => 'divider', 'label' => 'Pengaturan'],
            ['icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'label' => 'PPDB', 'url' => '/dashboard/ppdb', 'roles' => '*'],
            ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Pengguna', 'url' => '/dashboard/users', 'roles' => '*'],
            ['icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Sistem Utama', 'url' => '/dashboard/settings', 'roles' => '*'],
        ]);
    }
@endphp
@endphp

{{-- Desktop Sidebar --}}
<aside class="fixed left-0 top-0 h-screen bg-white dark:bg-navy-light border-r border-gray-200 dark:border-gray-800 z-50 transition-all duration-300 hidden lg:block"
       :class="sidebarOpen ? 'w-64' : 'w-20'">

    {{-- Logo --}}
    <div class="h-16 flex items-center px-4 border-b border-gray-100 dark:border-gray-800" :class="sidebarOpen ? 'justify-start gap-3' : 'justify-center'">
        <div class="w-10 h-10 rounded-xl bg-primary-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <span x-show="sidebarOpen" x-transition class="font-bold text-gray-900 dark:text-white text-sm">SMS Panel</span>
    </div>

    {{-- Nav Items --}}
    <nav class="p-3 space-y-0.5 overflow-y-auto h-[calc(100vh-4rem)]">
        @foreach($menus as $menu)
            @if(isset($menu['type']) && $menu['type'] === 'divider')
                <div class="pt-4 pb-1 px-3" x-show="sidebarOpen">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400">{{ $menu['label'] }}</span>
                </div>
            @else
                <a href="{{ $menu['url'] }}"
                    class="sidebar-link {{ request()->is(ltrim($menu['url'], '/') . '*') ? 'active' : '' }}"
                    :class="sidebarOpen ? '' : 'justify-center !px-0'"
                    title="{{ $menu['label'] }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $menu['icon'] }}"/></svg>
                    <span x-show="sidebarOpen" x-transition class="truncate">{{ $menu['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>
</aside>

{{-- Mobile Sidebar --}}
<aside x-show="sidebarMobile" x-transition:enter="transition-transform duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
       class="fixed left-0 top-0 h-screen w-64 bg-white dark:bg-navy-light border-r border-gray-200 dark:border-gray-800 z-50 lg:hidden">
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-100 dark:border-gray-800">
        <span class="font-bold text-gray-900 dark:text-white">SMS Panel</span>
        <button @click="sidebarMobile = false" class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <nav class="p-3 space-y-0.5 overflow-y-auto h-[calc(100vh-4rem)]">
        @foreach($menus as $menu)
            @if(isset($menu['type']) && $menu['type'] === 'divider')
                <div class="pt-4 pb-1 px-3"><span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 m-0 dark:text-gray-400">{{ $menu['label'] }}</span></div>
            @else
                <a href="{{ $menu['url'] }}" class="sidebar-link {{ request()->is(ltrim($menu['url'], '/') . '*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $menu['icon'] }}"/></svg>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>
</aside>
