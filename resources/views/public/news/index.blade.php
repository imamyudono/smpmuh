@extends('layouts.public')

@section('title', 'Berita & Pengumuman Sekolah')

@section('content')

{{-- Header --}}
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Berita & Informasi</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Update terkini mengenai kegiatan sekolah, prestasi siswa, pengumuman akademik, dan informasi PPDB.</p>

        {{-- Search & Filter --}}
        <div class="mt-8 max-w-3xl mx-auto flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" class="block w-full pl-10 pr-3 py-3 border border-gray-200 dark:border-gray-700 rounded-xl leading-5 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Cari judul berita...">
            </div>
            <select class="block w-full sm:w-48 pl-3 pr-10 py-3 text-base border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-xl">
                <option value="">Semua Kategori</option>
                <option value="akademik">Akademik</option>
                <option value="kegiatan">Kegiatan Siswa</option>
                <option value="prestasi">Prestasi</option>
                <option value="pengumuman">Pengumuman</option>
            </select>
        </div>
    </div>
</section>

{{-- News Grid --}}
<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($news as $index => $post)
            <article class="card overflow-hidden group flex flex-col h-full bg-white dark:bg-gray-800" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 100 }}ms">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=600&auto=format&fit=crop' }}" 
                         alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="badge badge-primary bg-white/90 backdrop-blur-sm shadow-sm text-primary-700">{{ $post->category->name ?? 'Umum' }}</span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col relative bg-white dark:bg-gray-800 z-10 -mt-2 rounded-t-xl transition-transform group-hover:-translate-y-2">
                    <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-3 gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $post->author->name ?? 'Admin' }}
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                        <a href="{{ route('news.show', $post->slug) }}" class="before:absolute before:inset-0">
                            {{ $post->title }}
                        </a>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3 mb-4 flex-1">
                        {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}
                    </p>
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center mt-auto">
                        <span class="text-primary-600 dark:text-primary-400 font-medium text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                        <span class="text-xs text-gray-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ $post->view_count }}
                        </span>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full pt-12 text-center text-gray-500">
                Belum ada berita yang diterbitkan.
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $news->links() }}
        </div>

    </div>
</section>

@endsection
