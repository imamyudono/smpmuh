@extends('layouts.public')

@section('title', 'Guru & Staf Pengajar')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-primary mb-4">Tenaga Pendidik</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Guru & Staf Pengajar</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Kami didukung oleh tenaga pendidik profesional, berdedikasi tinggi, dan tersertifikasi di bidangnya masing-masing.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($teachers as $index => $teacher)
            <div class="card overflow-hidden group" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                <div class="aspect-[3/4] relative overflow-hidden bg-gray-200 dark:bg-gray-800">
                    <img src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($teacher->user->name) . '&background=random&size=400' }}" 
                         alt="{{ $teacher->user->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-4 text-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-1">{{ $teacher->user->name }}</h3>
                    <p class="text-sm text-primary-600 dark:text-primary-400 mt-1">{{ $teacher->subject_specialty ?? 'Staf Pengajar' }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-full pt-12 text-center text-gray-500">
                Belum ada data guru yang tersedia.
            </div>
            @endforelse
        </div>
        
        <div class="mt-12 text-center">
            <button class="btn btn-secondary">Muat Lebih Banyak</button>
        </div>
    </div>
</section>
@endsection
