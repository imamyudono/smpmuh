@extends('layouts.public')

@section('title', $gallery->title)

@section('content')
<section class="pt-32 pb-16 bg-white dark:bg-navy min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="mb-12" x-data x-animate="'animate-fade-up'">
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-2 text-primary-600 dark:text-primary-400 font-medium mb-6 hover:gap-3 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Galeri
            </a>
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="badge badge-accent">{{ $gallery->category }}</span>
                        <span class="text-sm text-gray-500">{{ $gallery->event_date ? $gallery->event_date->format('d M Y') : $gallery->created_at->format('d M Y') }}</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4 leading-tight">{{ $gallery->title }}</h1>
                    <p class="text-lg text-gray-600 dark:text-gray-400">{{ $gallery->description }}</p>
                </div>
                <div class="shrink-0">
                    <div class="px-6 py-3 rounded-2xl bg-primary-50 dark:bg-primary-900/20 border border-primary-100 dark:border-primary-800 text-primary-700 dark:text-primary-400 font-bold">
                        {{ $gallery->images->count() }} Foto dalam Album
                    </div>
                </div>
            </div>
        </div>

        {{-- Photos Grid --}}
        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-6 space-y-6">
            @foreach($gallery->images as $index => $img)
            <div class="break-inside-avoid rounded-3xl overflow-hidden group relative cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500" 
                 x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                <img src="{{ asset('storage/' . $img->image_path) }}" 
                     alt="{{ $img->caption ?? $gallery->title }}" 
                     class="w-full h-auto object-cover group-hover:scale-110 transition-transform duration-700">
                
                {{-- Overlay on hover --}}
                <div class="absolute inset-0 bg-gray-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-6">
                    @if($img->caption)
                        <p class="text-white text-sm font-medium translate-y-4 group-hover:translate-y-0 transition-transform">{{ $img->caption }}</p>
                    @endif
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 scale-50 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all">
                        <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
