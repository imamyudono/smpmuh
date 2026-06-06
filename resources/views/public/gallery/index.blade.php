@extends('layouts.public')

@section('title', 'Galeri Kegiatan')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-primary mb-4">Momen Berharga</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Galeri Kegiatan</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Kumpulan dokumentasi kegiatan belajar mengajar, ekstrakurikuler, dan event-event penting sekolah.</p>

        {{-- Filter Buttons --}}
        <div class="mt-8 flex flex-wrap justify-center gap-2">
            @foreach(['Semua', 'Akademik', 'Ekstrakurikuler', 'Fasilitas', 'Acara Sekolah'] as $index => $filter)
                <button class="px-5 py-2 rounded-full text-sm font-medium transition-colors {{ $index === 0 ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    {{ $filter }}
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- Masonry Grid placeholder --}}
<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($galleries as $index => $gallery)
            <a href="{{ route('gallery.show', $gallery->slug) }}" class="group block rounded-3xl overflow-hidden relative aspect-square shadow-xl hover:shadow-2xl transition-all duration-500" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 100 }}ms">
                <img src="{{ $gallery->images->first() ? asset('storage/' . $gallery->images->first()->image_path) : 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=600&auto=format&fit=crop' }}" 
                     alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/20 to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="absolute inset-0 p-6 flex flex-col justify-end text-white">
                    <span class="badge badge-accent shadow-lg mb-3 self-start">{{ $gallery->category }}</span>
                    <h3 class="text-xl font-bold mb-1">{{ $gallery->title }}</h3>
                    <p class="text-sm text-gray-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002-2z"/></svg>
                        {{ $gallery->images->count() }} Foto
                    </p>
                </div>
            </a>
            @empty
            <div class="col-span-full pt-12 text-center text-gray-500">
                Belum ada album galeri yang tersedia.
            </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
