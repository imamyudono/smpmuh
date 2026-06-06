@extends('layouts.public')

@section('content')

{{-- ═══ HERO SECTION ═══ --}}
<section class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden">
    {{-- Background Image & Gradient Overlay --}}
    <div class="absolute inset-0 z-0">
        @if(!empty($globalSettings['hero_image']))
            <img src="{{ asset('storage/' . $globalSettings['hero_image']) }}"
                 alt="School Building" class="w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop"
                 alt="School Building" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-navy/80 dark:bg-navy/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 hero-gradient opacity-80 mix-blend-overlay"></div>
    </div>

    {{-- Hero Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full py-12 lg:py-24">
        <div class="max-w-3xl" x-data x-animate="'animate-fade-up'">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                {{ $globalSettings['hero_badge'] ?? 'Pendaftaran PPDB Dibuka!' }}
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold text-white leading-tight mb-6">
                {{ $globalSettings['hero_title'] ?? 'Bangun Masa Depan' }} <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">{{ $globalSettings['hero_title_highlight'] ?? 'Gemilang Bersama Kami.' }}</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl leading-relaxed">
                {{ $globalSettings['hero_subtitle'] ?? 'Sekolah menengah pertama terdepan dengan kurikulum inovatif, fasilitas modern, dan lingkungan belajar yang mendukung potensi siswa secara holistik.' }}
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ $globalSettings['hero_cta_link'] ?? '/ppdb' }}" class="btn btn-primary btn-lg group">
                    {{ $globalSettings['hero_cta_text'] ?? 'Daftar Sekarang' }}
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ $globalSettings['hero_cta2_link'] ?? '/profil' }}" class="btn btn-lg bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-md">
                    {{ $globalSettings['hero_cta2_text'] ?? 'Kenali Kami' }}
                </a>
            </div>
        </div>
    </div>

    {{-- Decorative Shapes Removed to prevent blocking --}}
</section>

{{-- ═══ STATISTICS SECTION ═══ --}}
<section class="py-12 -mt-16 relative z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass rounded-2xl p-8 shadow-xl" x-data x-animate="'animate-fade-up'">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-gray-200 dark:divide-gray-700">
                <div class="text-center px-4">
                    <div class="text-4xl font-extrabold text-primary-600 dark:text-primary-400 mb-1" x-data="counter" data-target="{{ $stats['students'] ?? 0 }}" x-text="current">0</div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Siswa Aktif</p>
                </div>
                <div class="text-center px-4">
                    <div class="text-4xl font-extrabold text-primary-600 dark:text-primary-400 mb-1" x-data="counter" data-target="{{ $stats['teachers'] ?? 0 }}" x-text="current">0</div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Guru Profesional</p>
                </div>
                <div class="text-center px-4">
                    <div class="text-4xl font-extrabold text-primary-600 dark:text-primary-400 mb-1" x-data="counter" data-target="{{ $stats['achievements'] ?? 0 }}" x-text="current">0</div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Prestasi Diraih</p>
                </div>
                <div class="text-center px-4">
                    <div class="text-4xl font-extrabold text-primary-600 dark:text-primary-400 mb-1" x-data="counter" data-target="{{ $stats['facilities'] ?? 0 }}" x-text="current">0</div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Fasilitas Modern</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ BENTO GRID FASILITAS ═══ --}}
<section class="py-24 bg-white dark:bg-navy-light relative overflow-hidden">
    {{-- Decorative Background --}}
    <div class="absolute top-0 right-0 -mr-64 -mt-64 w-[500px] h-[500px] rounded-full bg-primary-100 dark:bg-primary-900/10 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-16" x-data x-animate="'animate-fade-up'">
            <h2 class="text-primary-600 dark:text-primary-400 font-semibold tracking-wide uppercase text-sm mb-2">Fasilitas Sekolah</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ $globalSettings['facility_section_title'] ?? 'Lingkungan Belajar Terbaik.' }}</h3>
            <p class="text-gray-600 dark:text-gray-400">{{ $globalSettings['facility_section_subtitle'] ?? 'Kami menyediakan fasilitas lengkap untuk menunjang kegiatan akademik dan non-akademik siswa secara optimal.' }}</p>
        </div>

        <div class="bento-grid md:h-[600px]" x-data x-animate="'animate-fade-up'">
            @forelse($facilities as $index => $facility)
                @if($index === 0)
                {{-- Item 1: Large --}}
                <div class="bento-large relative rounded-2xl overflow-hidden group">
                    <img src="{{ $facility->image ? asset('storage/' . $facility->image) : 'https://images.unsplash.com/photo-1571260899304-42507011ec6a?q=80&w=1000&auto=format&fit=crop' }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <div class="bg-white/20 backdrop-blur-md rounded-lg p-2 inline-block mb-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-2xl font-bold text-white mb-2">{{ $facility->name }}</h4>
                        <p class="text-gray-200 text-sm">{{ Str::limit($facility->description, 100) }}</p>
                    </div>
                </div>
                @elseif($index === 1)
                {{-- Item 2: Wide --}}
                <div class="bento-wide relative rounded-2xl overflow-hidden group">
                    <img src="{{ $facility->image ? asset('storage/' . $facility->image) : 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1000&auto=format&fit=crop' }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6">
                        <h4 class="text-xl font-bold text-white mb-1">{{ $facility->name }}</h4>
                        <p class="text-gray-200 text-sm line-clamp-1">{{ $facility->description }}</p>
                    </div>
                </div>
                @elseif($index === 2)
                {{-- Item 3: Standard --}}
                <div class="relative rounded-2xl overflow-hidden group">
                    <img src="{{ $facility->image ? asset('storage/' . $facility->image) : 'https://images.unsplash.com/photo-1526676037777-05a232554f77?q=80&w=500&auto=format&fit=crop' }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6">
                        <h4 class="text-lg font-bold text-white mb-1">{{ $facility->name }}</h4>
                    </div>
                </div>
                @elseif($index === 3)
                {{-- Item 4: CTA Card --}}
                <div class="relative rounded-2xl overflow-hidden group bg-primary-600 flex items-center justify-center text-center p-6">
                    <div>
                        <h4 class="text-2xl font-bold text-white mb-2">{{ $stats['facilities'] ?? 0 }}+</h4>
                        <p class="text-primary-100 text-sm uppercase tracking-wider font-semibold">Fasilitas Lainnya</p>
                        <a href="/fasilitas" class="mt-4 inline-block text-white border-b border-white hover:text-amber-400 hover:border-amber-400 transition-colors">Lihat Semua</a>
                    </div>
                </div>
                @endif
            @empty
                {{-- Fallback if no facilities --}}
                <div class="bento-large relative rounded-2xl overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1571260899304-42507011ec6a?q=80&w=1000&auto=format&fit=crop" alt="Lab Komputer" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <h4 class="text-2xl font-bold text-white mb-2">Laboratorium Komputer</h4>
                        <p class="text-gray-200 text-sm">Dilengkapi dengan PC spesifikasi tinggi dan koneksi internet fiber optic.</p>
                    </div>
                </div>
                <div class="bento-wide relative rounded-2xl overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1000&auto=format&fit=crop" alt="Perpustakaan" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6">
                        <h4 class="text-xl font-bold text-white mb-1">Perpustakaan Digital</h4>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden group bg-primary-600 flex items-center justify-center text-center p-6">
                    <div>
                        <h4 class="text-2xl font-bold text-white mb-2">15+</h4>
                        <p class="text-primary-100 text-sm uppercase tracking-wider font-semibold">Fasilitas Lainnya</p>
                        <a href="/fasilitas" class="mt-4 inline-block text-white border-b border-white hover:text-amber-400 hover:border-amber-400 transition-colors">Lihat Semua</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══ LATEST NEWS SECTION ═══ --}}
<section class="py-24 bg-gray-50 dark:bg-navy border-t border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12" x-data x-animate="'animate-fade-up'">
            <div class="max-w-2xl">
                <h2 class="text-primary-600 dark:text-primary-400 font-semibold tracking-wide uppercase text-sm mb-2">Berita Info</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">{{ $globalSettings['news_section_title'] ?? 'Tetap Terhubung dengan Kami.' }}</h3>
            </div>
            <a href="/berita" class="btn btn-secondary mt-6 md:mt-0 shrink-0">Lihat Semua Berita</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" x-data x-animate="'animate-fade-up'">
            @forelse($latestNews as $post)
                <article class="card overflow-hidden group flex flex-col h-full bg-white dark:bg-gray-800">
                    <div class="relative h-48 overflow-hidden">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=600&auto=format&fit=crop" alt="News Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="badge badge-primary bg-white text-primary-600 shadow-sm">
                                {{ $post->category->name ?? 'Update' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-3 gap-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                            <a href="/berita/{{ $post->slug }}">
                                {{ $post->title }}
                            </a>
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3 mb-4 flex-1">
                            {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <a href="/berita/{{ $post->slug }}" class="text-primary-600 dark:text-primary-400 font-semibold text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══ CTA SECTION ═══ --}}
<section class="py-20 relative overflow-hidden bg-primary-900">
    @if(!empty($globalSettings['cta_image']))
        <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-luminosity" style="background-image: url('{{ asset('storage/' . $globalSettings['cta_image']) }}')"></div>
    @else
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1546410531-bea5aadcb6ce?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center opacity-40 mix-blend-luminosity"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-primary-950/80 to-primary-900/60 mix-blend-multiply"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" x-data x-animate="'animate-fade-up'">
        <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">{{ $globalSettings['cta_title'] ?? 'Siap Menjadi Bagian dari Kami?' }}</h2>
        <p class="text-lg text-primary-100 mb-10 max-w-2xl mx-auto">
            {{ $globalSettings['cta_subtitle'] ?? 'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 telah dibuka. Segera daftarkan diri Anda dan raih prestasi gemilang bersama ' . ($globalSettings['school_name'] ?? 'SMP Negeri 1') . '.' }}
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="/ppdb/daftar" class="btn btn-accent btn-lg text-base">
                Daftar PPDB Sekarang
            </a>
            <a href="/ppdb" class="btn btn-lg bg-white/10 text-white border-white/20 hover:bg-white/20">
                Alur Pendaftaran
            </a>
        </div>
    </div>
</section>

@endsection
