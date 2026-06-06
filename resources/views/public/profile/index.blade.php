@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')

{{-- Header Banner --}}
<section class="relative pt-32 pb-20 bg-primary-900 overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1592280771190-3e2e4d571952?q=80&w=2000')] bg-cover bg-center"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-primary-950 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-accent mb-4">Mengenal Lebih Dekat</span>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Profil {{ $globalSettings['school_name'] ?? 'SMP Negeri 1' }}</h1>
        <p class="text-primary-100 max-w-2xl mx-auto text-lg">{{ $globalSettings['vision'] ?? 'Membangun generasi cerdas, berkarakter mulia, dan berwawasan lingkungan menuju masa depan yang gemilang.' }}</p>
    </div>
</section>

{{-- Content Tabs --}}
<section class="py-16 bg-gray-50 dark:bg-navy-light min-h-[50vh]" x-data="{ tab: 'identitas' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Tab Navigation --}}
        <div class="flex flex-wrap justify-center gap-2 mb-12">
            @foreach(['identitas' => 'Identitas Sekolah', 'visi' => 'Visi & Misi', 'sejarah' => 'Sejarah Singkat'] as $key => $label)
                <button @click="tab = '{{ $key }}'" 
                        class="px-6 py-2.5 rounded-full font-medium transition-all duration-300"
                        :class="tab === '{{ $key }}' ? 'bg-primary-600 text-white shadow-md' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Tab Contents --}}
        <div class="card p-8 md:p-12 max-w-4xl mx-auto border-t-4 border-t-primary-500">
            
            {{-- Identitas --}}
            <div x-show="tab === 'identitas'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b pb-4 dark:border-gray-700">Identitas Sekolah</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <ul class="space-y-4">
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Nama Sekolah</span><span class="font-medium dark:text-white">{{ $globalSettings['school_name'] ?? 'SMP Negeri 1' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">NPSN</span><span class="font-medium dark:text-white">{{ $globalSettings['school_npsn'] ?? '20001111' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Akreditasi</span><span class="font-medium text-primary-600 dark:text-primary-400">{{ $globalSettings['accreditation'] ?? 'A' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Tahun Berdiri</span><span class="font-medium dark:text-white">{{ $globalSettings['founded_year'] ?? '1985' }}</span></li>
                        </ul>
                    </div>
                    <div>
                        <ul class="space-y-4">
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Alamat Lengkap</span><span class="font-medium dark:text-white">{{ $globalSettings['school_address'] ?? 'Jl. Pendidikan No. 1' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Email</span><span class="font-medium dark:text-white">{{ $globalSettings['school_email'] ?? 'info@smpn1.sch.id' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Telepon</span><span class="font-medium dark:text-white">{{ $globalSettings['school_phone'] ?? '(021) 1234567' }}</span></li>
                            <li class="flex flex-col"><span class="text-sm text-gray-500 dark:text-gray-400">Kepala Sekolah</span><span class="font-medium dark:text-white">{{ $globalSettings['principal_name'] ?? 'Dr. H. Ahmad Fauzi, M.Pd' }}</span></li>
                        </ul>
                    </div>
                </div>

                {{-- Principal Photo --}}
                @if(!empty($globalSettings['principal_photo']))
                <div class="mt-8 pt-6 border-t dark:border-gray-700">
                    <div class="flex items-center gap-6">
                        <img src="{{ asset('storage/' . $globalSettings['principal_photo']) }}" alt="{{ $globalSettings['principal_name'] ?? 'Kepala Sekolah' }}" class="w-24 h-24 rounded-2xl object-cover shadow-lg">
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg">{{ $globalSettings['principal_name'] ?? 'Kepala Sekolah' }}</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kepala Sekolah</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Visi Misi --}}
            <div x-show="tab === 'visi'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="mb-10 text-center">
                    <h2 class="text-xl font-semibold text-primary-600 dark:text-primary-400 mb-2 uppercase tracking-wider">Visi Sekolah</h2>
                    <p class="text-2xl md:text-3xl font-bold leading-relaxed text-gray-900 dark:text-white tracking-tight">
                        "{{ $globalSettings['vision'] ?? 'Terwujudnya Lulusan yang Bertaqwa, Cerdas, Terampil, Berkarakter, dan Berwawasan Lingkungan.' }}"
                    </p>
                </div>
                
                <div>
                    <h2 class="text-xl font-semibold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider text-center">Misi Sekolah</h2>
                    <ul class="space-y-4">
                        @php
                            $missions = isset($globalSettings['mission']) ? json_decode($globalSettings['mission'], true) : [
                                'Menyelenggarakan pendidikan yang berkualitas',
                                'Mengembangkan potensi siswa secara optimal'
                            ];
                            if(!is_array($missions)) $missions = [$globalSettings['mission']];
                        @endphp
                        @foreach($missions as $index => $misi)
                        <li class="flex items-start gap-4 p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 flex items-center justify-center font-bold shadow-inner">
                                {{ $index + 1 }}
                            </div>
                            <p class="text-gray-700 dark:text-gray-300 mt-1">{{ $misi }}</p>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Sejarah --}}
            <div x-show="tab === 'sejarah'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="prose prose-lg dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b pb-4 dark:border-gray-700">Sejarah Singkat</h2>
                
                @if(!empty($globalSettings['school_history']))
                    @foreach(explode("\n", $globalSettings['school_history']) as $paragraph)
                        @if(trim($paragraph))
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                @else
                    <p>{{ $globalSettings['school_name'] ?? 'SMP Negeri 1' }} didirikan pada tahun {{ $globalSettings['founded_year'] ?? '1985' }}. Seiring dengan perkembangan waktu, sekolah ini terus mengalami transformasi menjadi lembaga pendidikan yang unggul dan berkualitas.</p>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-6 border-t dark:border-gray-700">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $globalSettings['founded_year'] ?? '1985' }}</div>
                        <div class="text-xs text-gray-500 uppercase mt-1">Tahun Berdiri</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $stats['teachers'] ?? 0 }}</div>
                        <div class="text-xs text-gray-500 uppercase mt-1">Tenaga Pendidik</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $stats['students'] ?? 0 }}</div>
                        <div class="text-xs text-gray-500 uppercase mt-1">Siswa Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $globalSettings['accreditation'] ?? 'A' }}</div>
                        <div class="text-xs text-gray-500 uppercase mt-1">Akreditasi</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
