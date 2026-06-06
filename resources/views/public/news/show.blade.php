@extends('layouts.public')

@section('title', $post->title)

@section('content')
<article class="pt-32 pb-16 bg-white dark:bg-navy min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            {{-- Main Content --}}
            <div class="lg:w-2/3">
                <div x-data x-animate="'animate-fade-up'">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-primary-600 dark:text-primary-400 font-medium mb-6 hover:gap-3 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Berita
                    </a>
                    
                    <div class="mb-4 flex items-center gap-3">
                        <span class="badge badge-primary">{{ $post->category->name ?? 'Umum' }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                    </div>
                    
                    <h1 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white mb-8 leading-tight">
                        {{ $post->title }}
                    </h1>
                    
                    @if($post->featured_image)
                    <div class="rounded-3xl overflow-hidden mb-10 shadow-2xl">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover">
                    </div>
                    @endif
                    
                    <div class="prose prose-lg dark:prose-invert max-w-none prose-primary prose-p:text-gray-600 dark:prose-p:text-gray-300 prose-headings:text-gray-900 dark:prose-headings:text-white">
                        {!! nl2br($post->content) !!}
                    </div>
                </div>
            </div>
            
            {{-- Sidebar --}}
            <div class="lg:w-1/3 space-y-12">
                {{-- Author Box --}}
                <div class="bg-gray-50 dark:bg-gray-800/50 rounded-3xl p-6 border border-gray-100 dark:border-gray-700" x-data x-animate="'animate-fade-up'">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Penulis</h3>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold">
                            {{ substr($post->author->name ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 dark:text-white">{{ $post->author->name ?? 'Administrator' }}</div>
                            <div class="text-sm text-gray-500">Tim Humas Sekolah</div>
                        </div>
                    </div>
                </div>
                
                {{-- Related News --}}
                <div class="space-y-6" x-data x-animate="'animate-fade-up'">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Berita Terkait</h3>
                    <div class="space-y-6">
                        @foreach($relatedPosts as $rp)
                        <a href="{{ route('news.show', $rp->slug) }}" class="group flex gap-4">
                            <div class="w-24 h-20 rounded-xl overflow-hidden shrink-0 bg-gray-200">
                                <img src="{{ $rp->featured_image ? asset('storage/' . $rp->featured_image) : 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=200&auto=format&fit=crop' }}" 
                                     alt="Related" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white line-clamp-2 group-hover:text-primary-600 transition-colors">
                                    {{ $rp->title }}
                                </h4>
                                <div class="text-xs text-gray-500 mt-1">{{ $rp->published_at ? $rp->published_at->format('d M Y') : $rp->created_at->format('d M Y') }}</div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>
@endsection
