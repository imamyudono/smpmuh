@extends('layouts.public')

@section('title', 'Informasi PPDB 2026/2027')

@section('content')

{{-- Hero PPDB --}}
<section class="relative pt-32 pb-20 bg-primary-900 overflow-hidden">
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-primary-900 to-primary-950"></div>
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-20 pointer-events-none">
        <div class="absolute -top-[20%] -right-[10%] w-[70%] h-[70%] rounded-full bg-primary-500 blur-[120px]"></div>
        <div class="absolute -bottom-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-accent-500 blur-[120px]"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" x-data x-animate="'animate-fade-up'">
        <span class="badge badge-accent mb-4 font-bold tracking-wider px-4 py-1.5 border border-accent-400/30">TAHUN AJARAN 2026/2027</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-6">Penerimaan Peserta Didik Baru</h1>
        <p class="text-primary-100 max-w-2xl mx-auto text-lg mb-10">Mari bergabung menjadi bagian dari keluarga besar SMP 1 Muhammadiyah Majalaya. Wujudkan mimpimu melalui pendidikan berkualitas dan berkarakter.</p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="/ppdb/daftar" class="btn btn-accent btn-lg text-base shadow-lg shadow-accent-500/30">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Daftar Sekarang
            </a>
            <a href="/ppdb/status" class="btn btn-lg bg-white/10 text-white border-white/20 hover:bg-white/20 backdrop-blur-sm">
                Cek Status Pendaftaran
            </a>
        </div>
    </div>
</section>

{{-- Info grid --}}
<section class="py-20 bg-gray-50 dark:bg-navy-light relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center mb-24">
            <div x-data x-animate="'animate-slide-left'">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Persyaratan <span class="text-primary-600 dark:text-primary-400">Pendaftaran</span></h2>
                <ul class="space-y-5">
                    @foreach([
                        ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'text' => 'Berasal dari lulusan SD/MI atau sederajat.'],
                        ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'text' => 'Mengisi formulir pendaftaran secara online dengan data yang valid.'],
                        ['icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12', 'text' => 'Mengunggah scan KK, Akte Kelahiran, Pas Foto, dan Nilai Rapor (opsional).'],
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Berusia maksimal 15 tahun pada tanggal 1 Juli tahun berjalan.']
                    ] as $req)
                    <li class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-900/40 text-primary-600 dark:text-primary-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $req['icon'] }}"/></svg>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 pt-2 leading-relaxed">{{ $req['text'] }}</p>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="relative" x-data x-animate="'animate-fade-up'">
                <div class="absolute inset-0 bg-primary-200 dark:bg-primary-900 rounded-3xl transform rotate-3 scale-105 opacity-50"></div>
                <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=800&auto=format&fit=crop" class="relative z-10 rounded-3xl shadow-xl w-full object-cover aspect-[4/3]" alt="Siswa Belajar">
            </div>
        </div>

        {{-- Timeline --}}
        <div class="max-w-4xl mx-auto" x-data x-animate="'animate-fade-up'">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Jadwal & <span class="text-primary-600 dark:text-primary-400">Jalur Penerimaan</span></h2>
                <p class="text-gray-600 dark:text-gray-400">Pahami jadwal penting berikut agar tidak ketinggalan proses seleksi PPDB.</p>
            </div>

            <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-300 dark:before:via-gray-700 before:to-transparent">
                
                @php
                    $timelines = [
                        ['date' => '01 - 15 Mei 2026', 'title' => 'Pendaftaran Online', 'desc' => 'Pengisian formulir dan unggah berkas pendaftaran via website.'],
                        ['date' => '16 - 20 Mei 2026', 'title' => 'Verifikasi Berkas', 'desc' => 'Panitia akan memverifikasi kesesuaian data dan dokumen yang diunggah.'],
                        ['date' => '25 Mei 2026', 'title' => 'Pengumuman Lulus', 'desc' => 'Hasil seleksi diumumkan melalui website dan email pendaftar.'],
                        ['date' => '26 - 31 Mei 2026', 'title' => 'Daftar Ulang', 'desc' => 'Calon siswa yang lulus wajib melakukan daftar ulang secara luring/offline.'],
                    ];
                @endphp

                @foreach($timelines as $index => $item)
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-gray-50 dark:border-navy-light bg-primary-600 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        {{ $index + 1 }}
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] card p-6 hover:border-primary-500 transition-colors">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-bold text-lg text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                        </div>
                        <p class="text-sm font-semibold text-primary-600 dark:text-primary-400 mb-2">{{ $item['date'] }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

    </div>
</section>

@endsection
