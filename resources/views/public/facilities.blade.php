@extends('layouts.public')

@section('title', 'Fasilitas Sekolah')

@section('content')
<section class="pt-32 pb-12 bg-white dark:bg-navy border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-primary mb-4">Sarana Prasarana</span>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Fasilitas Sekolah</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Kami menyediakan lingkungan belajar yang nyaman dengan fasilitas berstandar tinggi untuk menunjang kegiatan belajar mengajar.</p>
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($facilities as $index => $item)
            <div class="card overflow-hidden group" x-data x-animate="'animate-fade-up'" style="animation-delay: {{ $index * 50 }}ms">
                <div class="aspect-video relative overflow-hidden bg-gray-200 dark:bg-gray-800">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=800&auto=format&fit=crop' }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->name }}">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $item->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $item->description }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-full pt-12 text-center text-gray-500">
                Belum ada data fasilitas yang tersedia.
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
