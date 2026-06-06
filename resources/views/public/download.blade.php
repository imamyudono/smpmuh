@extends('layouts.public')

@section('title', 'Pusat Unduhan')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-primary mb-4">Download Center</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Dokumen & Berkas Publik</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Unduh berbagai dokumen resmi sekolah seperti brosur PPDB, kalender pendidikan, formulir, dan panduan siswa.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data x-animate="'animate-fade-up'">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($downloads as $index => $file)
            <div class="card p-5 flex items-center justify-between hover:border-primary-500 transition-colors group" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                <div class="flex items-center gap-4 overflow-hidden">
                    @php
                        $isPdf = str_contains(strtolower($file->file_type), 'pdf');
                        $iconClass = $isPdf ? 'bg-red-100 text-red-600 dark:bg-red-900/30' : 'bg-blue-100 text-blue-600 dark:bg-blue-900/30';
                    @endphp
                    <div class="w-12 h-12 rounded-xl {{ $iconClass }} flex items-center justify-center shrink-0">
                        @if($isPdf)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9h1.5m1.5 0h1.5M9 13h6m-6 4h4"/></svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>
                    <div class="truncate">
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white truncate group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $file->title }}</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ strtoupper($file->file_type) }} • {{ $file->file_size }}</p>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="shrink-0 w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 flex items-center justify-center hover:bg-primary-600 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </a>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-gray-500">
                Belum ada berkas unduhan yang tersedia.
            </div>
            @endforelse
        </div>
        
    </div>
</section>
@endsection
