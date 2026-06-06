@extends('layouts.public')

@section('title', 'Prestasi Siswa & Sekolah')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-accent mb-4">Hall of Fame</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Prestasi & Penghargaan</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Deretan prestasi membanggakan yang diraih oleh siswa-siswi dan institusi sekolah dari tingkat kota hingga internasional.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="space-y-6">
            @forelse($achievements as $index => $item)
            <div class="card p-6 flex flex-col sm:flex-row gap-6 items-start sm:items-center hover:border-primary-500 transition-colors" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                {{-- Icon --}}
                <div class="shrink-0 w-16 h-16 rounded-2xl flex items-center justify-center
                    {{ $item->level === 'Internasional' ? 'bg-accent-100 text-accent-700 dark:bg-accent-900/30 dark:text-accent-400' : 
                     ($item->level === 'Nasional' ? 'bg-accent-50 text-accent-600 dark:bg-accent-900/20 dark:text-accent-400' : 
                     ($item->level === 'Provinsi' ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/20 dark:text-primary-400' : 
                                  'bg-primary-50/50 text-primary-500 dark:bg-primary-900/10 dark:text-primary-400')) }}">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                
                {{-- Info --}}
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="badge {{ $item->category === 'Akademik' ? 'badge-primary' : 'badge-accent' }} text-xs">Tingkat {{ $item->level }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Tahun {{ $item->date ? $item->date->format('Y') : '2026' }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $item->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        {{ $item->description }}
                        @if($item->participants)
                            <br>Oleh: <span class="font-semibold text-gray-900 dark:text-white">{{ is_array($item->participants) ? implode(', ', $item->participants) : $item->participants }}</span>
                        @endif
                    </p>
                </div>
            </div>
            @empty
            <div class="col-span-full pt-12 text-center text-gray-500">
                Belum ada data prestasi yang tersedia.
            </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
