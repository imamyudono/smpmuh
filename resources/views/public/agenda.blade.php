@extends('layouts.public')

@section('title', 'Agenda Sekolah')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-primary mb-4">Kalender Akademik</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Agenda Sekolah</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Jadwal kegiatan belajar mengajar, ujian, libur nasional, dan acara-acara penting SMP 1 Muhammadiyah Majalaya.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data x-animate="'animate-fade-up'">
        
        {{-- Agenda List --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-900 dark:text-white">Bulan Ini (Maret 2026)</h3>
                <div class="flex gap-2">
                    <button class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-white dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                    <button class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-white dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                </div>
            </div>
            
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($agendas as $index => $agenda)
                <li class="p-6 flex flex-col sm:flex-row gap-6 items-start hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                    {{-- Date Block --}}
                    <div class="shrink-0 w-20 flex flex-col items-center justify-center p-3 rounded-xl bg-primary-50 dark:bg-primary-900/20 text-center border border-primary-100 dark:border-primary-800/30">
                        <span class="text-3xl font-bold text-primary-600 dark:text-primary-400 leading-none">{{ $agenda->start_date->format('d') }}</span>
                        <span class="text-xs font-semibold text-primary-600 dark:text-primary-400 uppercase mt-1">{{ $agenda->start_date->translatedFormat('M') }}</span>
                    </div>
                    
                    {{-- Info Block --}}
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="badge badge-accent bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-xs">{{ $agenda->type }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> 
                                {{ $agenda->start_date->format('H:i') }} - {{ $agenda->end_date ? $agenda->end_date->format('H:i') : 'Selesai' }}
                            </span>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $agenda->title }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $agenda->description }}</p>
                        @if($agenda->location)
                        <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ $agenda->location }}
                        </div>
                        @endif
                    </div>
                </li>
                @empty
                <div class="p-12 text-center text-gray-500">
                    Belum ada agenda kegiatan yang terdaftar.
                </div>
                @endforelse
            </ul>
        </div>
        
    </div>
</section>
@endsection
