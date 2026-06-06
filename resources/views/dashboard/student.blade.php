@extends('layouts.dashboard')

@section('title', 'Panel Siswa')

@section('content')
<div class="mb-6" x-data x-animate="'animate-fade-up'">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-500 dark:text-gray-400 mt-1">Berikut adalah ringkasan progres dan jadwal Anda hari ini.</p>
</div>

{{-- Header Profil Akademik Ringkas --}}
<div class="card bg-primary-600 dark:bg-primary-900/50 rounded-2xl p-6 sm:p-8 text-white shadow-lg shadow-primary-600/20 mb-8 border border-primary-500 dark:border-primary-800" x-data x-animate="'animate-fade-up'">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center font-bold text-2xl border-2 border-white/40">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover rounded-full">
                @else
                    {{ substr(auth()->user()->name, 0, 1) }}
                @endif
            </div>
            <div>
                <h2 class="text-xl font-bold">{{ $student->user->name ?? 'Nama Siswa' }}</h2>
                <div class="flex gap-4 mt-1 text-primary-100 text-sm">
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg> NISN: {{ $student->nisn }}</span>
                </div>
            </div>
        </div>
        <div class="hidden sm:block w-px h-12 bg-white/20"></div>
        <div class="flex gap-8">
            <div>
                <p class="text-primary-200 text-xs uppercase tracking-wider font-semibold mb-1">Kelas Aktif</p>
                <p class="font-bold text-lg">{{ $student->class?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-primary-200 text-xs uppercase tracking-wider font-semibold mb-1">Wali Kelas</p>
                <p class="font-bold text-lg">{{ $student->class?->homeroomTeacher?->name ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Jadwal Pelajaran Hari Ini --}}
        <div class="card p-6 shadow-sm border border-gray-100 dark:border-gray-800" x-data x-animate="'animate-fade-up'" style="animation-delay: 100ms;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Jadwal Hari Ini ({{ now()->translatedFormat('l') }})
                </h3>
            </div>
            
            <div class="space-y-3">
                @forelse($todaySchedules as $schedule)
                <div class="flex items-start gap-4 p-4 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-800 hover:border-emerald-200 dark:hover:border-emerald-800 transition-colors">
                    <div class="w-20 shrink-0 text-center">
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ substr($schedule->start_time, 0, 5) }}</p>
                        <p class="text-xs text-gray-500">{{ substr($schedule->end_time, 0, 5) }}</p>
                    </div>
                    <div class="w-px h-auto bg-gray-200 dark:bg-gray-700 self-stretch"></div>
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-white">{{ $schedule->subject?->name ?? 'Mata Pelajaran' }}</h4>
                        <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $schedule->teacher?->user?->name ?? $schedule->teacher?->name ?? 'Guru Pendidik' }}
                        </p>
                    </div>
                    <div class="ml-auto flex items-center h-full">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50">
                            {{ $schedule->room ?? 'Lab/Kelas' }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-gray-500 font-medium">Tidak ada jadwal mata pelajaran hari ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Rekap Nilai per Mata Pelajaran --}}
        <div class="card p-6 shadow-sm border border-gray-100 dark:border-gray-800" x-data x-animate="'animate-fade-up'" style="animation-delay: 200ms;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Nilai Evaluasi Terbaru (Per Mata Pelajaran)
                </h3>
            </div>

            @forelse($grades as $mapel => $mapelGrades)
                <div class="mb-4 last:mb-0">
                    <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">{{ $mapel }}</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($mapelGrades->take(3) as $grade)
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-3 border border-gray-100 dark:border-gray-800 flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 capitalize">{{ $grade->type ?? 'Evaluasi' }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5" title="{{ $grade->created_at }}">{{ $grade->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="text-lg font-black {{ $grade->score < 75 ? 'text-red-500' : 'text-primary-600 dark:text-primary-400' }}">
                                    {{ rtrim(rtrim(number_format($grade->score, 2, '.', ''), '0'), '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                    Belum ada nilai yang diinput semester ini.
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        {{-- Kehadiran Bulan Ini --}}
        <div class="card p-6 shadow-sm border border-gray-100 dark:border-gray-800" x-data x-animate="'animate-fade-up'" style="animation-delay: 150ms;">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">Statistik Kehadiran (Bulan Ini)</h3>
            
            <div class="relative w-32 h-32 mx-auto mb-6 flex items-center justify-center">
                <svg viewBox="0 0 36 36" class="w-full h-full text-emerald-500">
                    <path class="text-gray-100 dark:text-gray-800" stroke-width="3" stroke="currentColor" fill="none"
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    <path stroke-dasharray="{{ $attendanceStats['percentage'] }}, 100" class="text-emerald-500" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none"
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                </svg>
                <div class="absolute flex flex-col items-center justify-center">
                    <span class="text-3xl font-black text-gray-900 dark:text-white">{{ $attendanceStats['percentage'] }}%</span>
                    <span class="text-xs text-gray-500">Hadir</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-3 border border-emerald-100 dark:border-emerald-900/30">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Hadir</p>
                    <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400">{{ $attendanceStats['hadir'] }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-3 border border-yellow-100 dark:border-yellow-900/30">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Izin</p>
                    <p class="text-xl font-bold text-yellow-600 dark:text-yellow-500">{{ $attendanceStats['izin'] }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-3 border border-orange-100 dark:border-orange-900/30">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Sakit</p>
                    <p class="text-xl font-bold text-orange-600 dark:text-orange-400">{{ $attendanceStats['sakit'] }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-3 border border-red-100 dark:border-red-900/30">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Alpa</p>
                    <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ $attendanceStats['alpa'] }}</p>
                </div>
            </div>
            @if($attendanceStats['total'] == 0)
                <p class="text-xs text-center text-gray-400 mt-4">Belum ada absensi tercatat di bulan ini.</p>
            @endif
        </div>

        {{-- Agenda Terdekat --}}
        <div class="card p-6 shadow-sm border border-gray-100 dark:border-gray-800" x-data x-animate="'animate-fade-up'" style="animation-delay: 250ms;">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-4 mb-4">Agenda Sekolah</h3>
            <ul class="space-y-4">
                @forelse($upcomingAgendas as $agenda)
                <li class="flex items-start gap-3">
                    <div class="shrink-0 w-12 h-12 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 flex flex-col items-center justify-center">
                        <span class="text-xs text-primary-600 dark:text-primary-400 font-bold uppercase">{{ $agenda->start_date->translatedFormat('M') }}</span>
                        <span class="text-lg font-black text-gray-900 dark:text-white leading-none">{{ $agenda->start_date->format('d') }}</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $agenda->title }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $agenda->description ?? $agenda->location ?? 'Sekolah' }}</p>
                    </div>
                </li>
                @empty
                <li class="text-center py-4 text-gray-500 dark:text-gray-400">
                    <p class="text-sm">Belum ada agenda terdekat.</p>
                </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
