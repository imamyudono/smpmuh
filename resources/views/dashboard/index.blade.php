@extends('layouts.dashboard')

@section('title', 'Beranda Utama')

@section('content')
<div class="mb-6" x-data x-animate="'animate-fade-up'">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-500 dark:text-gray-400 mt-1">Berikut adalah ringkasan informasi sekolah hari ini.</p>
</div>

{{-- Statistik Khusus Role --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8" x-data x-animate="'animate-fade-up'" style="animation-delay: 100ms;">
    @if(auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin')
        <x-stat-card title="Total Siswa" :value="$stats['students']" icon="users" color="primary" />
        <x-stat-card title="Total Guru" :value="$stats['teachers']" icon="user" color="emerald" />
        <x-stat-card title="Kelas Aktif" :value="$stats['classes']" icon="academic-cap" color="amber" />
        <x-stat-card title="Total Prestasi" :value="$stats['achievements']" icon="trophy" color="indigo" />
    @elseif(auth()->user()->role === 'teacher')
        <x-stat-card title="Total Siswa" :value="$stats['students']" icon="users" color="primary" />
        <x-stat-card title="Jadwal Hari Ini" value="0" icon="calendar" color="emerald" />
        <x-stat-card title="Total Kelas" :value="$stats['classes']" icon="academic-cap" color="amber" />
        <x-stat-card title="Total Berita" :value="$stats['posts']" icon="document-text" color="indigo" />
    @elseif(auth()->user()->role === 'student')
        <x-stat-card title="Total Siswa" :value="$stats['students']" icon="users" color="primary" />
        <x-stat-card title="Kelas Aktif" :value="$stats['classes']" icon="academic-cap" color="emerald" />
        <x-stat-card title="Total Fasilitas" :value="$stats['facilities']" icon="building-office" color="amber" />
        <x-stat-card title="Total Prestasi" :value="$stats['achievements']" icon="trophy" color="indigo" />
    @endif
</div>

{{-- Konten Utama --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6" x-data x-animate="'animate-fade-up'" style="animation-delay: 200ms;">
        {{-- Berita Terbaru --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Berita Terbaru</h3>
                <a href="{{ route('dashboard.cms.posts.index') }}" class="text-sm text-primary-600 hover:text-primary-700 dark:hover:text-primary-500 font-medium">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @forelse($latestPosts as $post)
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-800">
                    <div class="flex items-center gap-2 mb-2 text-sm text-gray-500">
                        <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-900/30 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-400">{{ $post->category->name ?? 'Umum' }}</span>
                        <span>•</span>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">{{ $post->title }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                </div>
                @empty
                <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                    <p class="text-sm">Belum ada berita yang diterbitkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6" x-data x-animate="'animate-fade-up'" style="animation-delay: 300ms;">
        {{-- Ringkasan Data --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Ringkasan Data</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Total Fasilitas</span>
                    <span class="font-bold text-gray-900 dark:text-white">{{ $stats['facilities'] }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Total Berita</span>
                    <span class="font-bold text-gray-900 dark:text-white">{{ $stats['posts'] }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-900/50">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Total Prestasi</span>
                    <span class="font-bold text-gray-900 dark:text-white">{{ $stats['achievements'] }}</span>
                </div>
            </div>
        </div>

        {{-- Agenda Terdekat --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Agenda Terdekat</h3>
            <ul class="space-y-4">
                @forelse($upcomingAgendas as $agenda)
                <li class="flex items-start gap-3">
                    <div class="shrink-0 w-12 h-12 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 flex flex-col items-center justify-center">
                        <span class="text-xs text-primary-600 dark:text-primary-400 font-bold uppercase">{{ $agenda->start_date->translatedFormat('M') }}</span>
                        <span class="text-lg font-black text-gray-900 dark:text-white leading-none">{{ $agenda->start_date->format('d') }}</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $agenda->title }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $agenda->location ?? 'Sekolah' }}</p>
                    </div>
                </li>
                @empty
                <li class="text-center py-4 text-gray-500 dark:text-gray-400">
                    <p class="text-sm">Belum ada agenda mendatang.</p>
                </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
