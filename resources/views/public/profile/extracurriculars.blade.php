@extends('layouts.public')

@section('title', 'Ekstrakurikuler')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-accent mb-4">Pengembangan Minat & Bakat</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Ekstrakurikuler Semsa</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Kami menyediakan berbagai wadah ekstrakurikuler untuk mewadahi minat, bakat, dan kreativitas siswa di luar jam akademik.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($extracurriculars as $index => $item)
            <div class="card overflow-hidden group hover:border-primary-500 transition-all duration-500" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                <div class="aspect-video relative overflow-hidden bg-gray-200 dark:bg-gray-800">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=800&auto=format&fit=crop' }}" 
                         alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="badge badge-accent bg-white/90 backdrop-blur-sm shadow-sm text-primary-700">{{ $item->name }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $item->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2">{{ $item->description }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center text-xs text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $item->schedule ?? 'Jadwal Fleksibel' }}
                        </span>
                        @if($item->max_members)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Maks. {{ $item->max_members }} Siswa
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-gray-500">
                Belum ada data ekstrakurikuler yang tersedia.
            </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
