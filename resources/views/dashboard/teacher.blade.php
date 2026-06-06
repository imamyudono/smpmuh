@extends('layouts.dashboard')
@section('title', 'Guru Command Center')
@section('content')
<div class="space-y-8 pb-12">
    {{-- Header Section --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 via-primary-700 to-indigo-800 p-8 text-white shadow-2xl shadow-primary-500/20" x-data x-animate="'animate-fade-up'">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight">
                    @php
                        $hour = date('H');
                        $greeting = 'Selamat Pagi';
                        if ($hour >= 11) $greeting = 'Selamat Siang';
                        if ($hour >= 15) $greeting = 'Selamat Sore';
                        if ($hour >= 19) $greeting = 'Selamat Malam';
                    @endphp
                    {{ $greeting }}, Bapak/Ibu {{ auth()->user()->name }}!
                </h1>
                <p class="text-primary-100 mt-2 font-medium opacity-90">Hari ini adalah {{ now()->translatedFormat('l, d F Y') }}. Siap untuk mencerdaskan generasi bangsa?</p>
                <div class="flex gap-4 mt-6">
                    <div class="px-4 py-2 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider">{{ $todaySchedules->count() }} Kelas Hari Ini</span>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block shrink-0">
                <div class="w-32 h-32 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20 flex items-center justify-center rotate-3 shadow-inner">
                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
        </div>
        {{-- Abstract Shapes --}}
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-indigo-500/20 rounded-full blur-2xl"></div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" x-data x-animate="'animate-fade-up'" style="animation-delay: 100ms;">
        {{-- Attendance Chart Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden relative">
            <div class="flex flex-col gap-4 relative z-10">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Kehadiran Hari Ini</span>
                </div>
                <div>
                    @php 
                        $attPercent = ($attendanceStats && $attendanceStats->total > 0) ? round(($attendanceStats->present / $attendanceStats->total) * 100) : 0;
                    @endphp
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black text-gray-900 dark:text-white">{{ $attPercent }}%</span>
                        <span class="text-xs font-bold text-gray-500 mb-1.5">Siswa Hadir</span>
                    </div>
                    <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full mt-3 overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-1000" style="width: {{ $attPercent }}%"></div>
                    </div>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:bg-emerald-500/10 transition-all"></div>
        </div>

        {{-- Grading Progress Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden relative">
            <div class="flex flex-col gap-4 relative z-10">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 rounded-2xl bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Progress Nilai</span>
                </div>
                <div>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black text-gray-900 dark:text-white">{{ $gradingProgress }}%</span>
                        <span class="text-xs font-bold text-gray-500 mb-1.5">Siswa Dinilai</span>
                    </div>
                    <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full mt-3 overflow-hidden">
                        <div class="h-full bg-primary-500 rounded-full transition-all duration-1000" style="width: {{ $gradingProgress }}%"></div>
                    </div>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-primary-500/5 rounded-full blur-2xl group-hover:bg-primary-500/10 transition-all"></div>
        </div>

        {{-- Avg Grade Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden relative">
            <div class="flex flex-col gap-4 relative z-10">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Rata-rata Kelas</span>
                </div>
                <div>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black text-gray-900 dark:text-white">{{ number_format($averageGrade, 1) }}</span>
                        <span class="text-xs font-bold text-gray-500 mb-1.5">Point</span>
                    </div>
                    <div class="flex items-center gap-1 mt-3">
                        <span class="text-xs font-black text-amber-600 uppercase">Performa {{ $averageGrade >= 75 ? 'Baik' : 'Perlu Bimbingan' }}</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-500/5 rounded-full blur-2xl group-hover:bg-amber-500/10 transition-all"></div>
        </div>

        {{-- Class Managed Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden relative">
            <div class="flex flex-col gap-4 relative z-10">
                <div class="flex items-center justify-between">
                    <span class="p-2.5 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Siswa</span>
                </div>
                <div>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black text-gray-900 dark:text-white">{{ $homeroomClass->students_count ?? '0' }}</span>
                        <span class="text-xs font-bold text-gray-500 mb-1.5">Siswa Terdaftar</span>
                    </div>
                    <div class="flex items-center gap-2 mt-3 overflow-hidden">
                        <div class="flex -space-x-2">
                             @foreach($homeroomClass->students->take(3) as $st)
                                <div class="w-6 h-6 rounded-full bg-primary-100 border-2 border-white dark:border-gray-800 flex items-center justify-center text-[8px] font-black text-primary-600">
                                    {{ substr($st->user->name, 0, 1) }}
                                </div>
                             @endforeach
                        </div>
                        <span class="text-[10px] text-gray-400 font-medium">+{{ $homeroomClass->students_count - 3 }} Lainnya</span>
                    </div>
                </div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl group-hover:bg-indigo-500/10 transition-all"></div>
        </div>
    </div>

    {{-- Quick Action Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" x-data x-animate="'animate-fade-up'" style="animation-delay: 200ms;">
        <a href="{{ route('dashboard.grades.index') }}" class="group p-4 bg-emerald-600 hover:bg-emerald-700 rounded-2xl flex items-center gap-4 transition-all shadow-lg shadow-emerald-500/20">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <span class="font-bold text-white text-sm">Input Nilai</span>
        </a>
        <a href="{{ route('dashboard.attendance.index') }}" class="group p-4 bg-primary-600 hover:bg-primary-700 rounded-2xl flex items-center gap-4 transition-all shadow-lg shadow-primary-500/20">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <span class="font-bold text-white text-sm">Presensi</span>
        </a>
        <a href="{{ route('dashboard.grades.weights.index') }}" class="group p-4 bg-amber-600 hover:bg-amber-700 rounded-2xl flex items-center gap-4 transition-all shadow-lg shadow-amber-500/20">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
            </div>
            <span class="font-bold text-white text-sm">Bobot Nilai</span>
        </a>
        <a href="{{ route('dashboard.academic.schedules.index') }}" class="group p-4 bg-indigo-600 hover:bg-indigo-700 rounded-2xl flex items-center gap-4 transition-all shadow-lg shadow-indigo-500/20">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <span class="font-bold text-white text-sm">Cek Jadwal</span>
        </a>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Schedule Section --}}
        <div class="lg:col-span-2 space-y-6" x-data x-animate="'animate-fade-up'" style="animation-delay: 300ms;">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-gray-900 dark:text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-primary-600 rounded-full"></span>
                    Jadwal Mengajar Hari Ini
                </h3>
            </div>
            
            <div class="grid grid-cols-1 gap-4">
                @forelse($todaySchedules as $schedule)
                <div class="relative group bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                    <div class="flex flex-col sm:flex-row gap-6">
                        <div class="shrink-0 flex sm:flex-col items-center justify-center w-24 h-24 bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-700">
                            <span class="text-lg font-black text-primary-600">{{ substr($schedule->start_time, 0, 5) }}</span>
                            <span class="hidden sm:block w-4 h-px bg-gray-300 dark:bg-gray-700 my-1"></span>
                            <span class="text-xs font-bold text-gray-400">{{ substr($schedule->end_time, 0, 5) }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 dark:text-white group-hover:text-primary-600 transition-colors">{{ $schedule->subject->name }}</h4>
                                    <div class="flex items-center gap-4 mt-3">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-xs font-black">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            Kls {{ $schedule->schoolClass->name }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-xs font-black">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            R. {{ $schedule->room ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <a href="{{ route('dashboard.attendance.create', ['schedule_id' => $schedule->id, 'class_id' => $schedule->class_id, 'subject_id' => $schedule->subject_id]) }}" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-black shadow-lg shadow-emerald-500/20 transition-all">Presensi</a>
                                    <a href="{{ route('dashboard.grades.index', ['class_id' => $schedule->class_id, 'subject_id' => $schedule->subject_id]) }}" class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-xl text-xs font-black shadow-lg shadow-primary-500/20 transition-all text-center">Nilai</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-3xl p-12 text-center border-2 border-dashed border-gray-200 dark:border-gray-700">
                    <p class="font-bold text-gray-500">Tidak ada jadwal aktif saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Sidebar Content --}}
        <div class="space-y-8" x-data x-animate="'animate-fade-up'" style="animation-delay: 400ms;">
            {{-- Class List Section --}}
            <div class="space-y-4">
                <h3 class="text-xl font-black text-gray-900 dark:text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-amber-500 rounded-full"></span>
                    Kelas Anda
                </h3>
                <div class="grid grid-cols-1 gap-4">
                    @foreach($teacherClasses as $cls)
                    <div class="p-6 bg-white dark:bg-gray-800 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-lg transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-black uppercase text-amber-600 tracking-widest">Kelas {{ $cls->grade_level }}</span>
                            @if($homeroomClass && $homeroomClass->id == $cls->id)
                                <span class="bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-tighter shadow-sm flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>Wali</span>
                            @endif
                        </div>
                        <h4 class="text-lg font-black text-gray-900 dark:text-white">{{ $cls->name }}</h4>
                        <div class="flex items-center justify-between mt-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-xs font-bold text-gray-400">{{ $cls->students_count }} Siswa</span>
                            <a href="{{ route('dashboard.students.index', ['class_id' => $cls->id]) }}" class="text-xs font-black text-primary-600 hover:underline">Kelola Siswa</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Agendas Section --}}
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-black text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Agenda Sekolah
                </h3>
                <div class="space-y-6">
                    @forelse($upcomingAgendas as $agenda)
                    <div class="flex items-start gap-4">
                        <div class="shrink-0 w-12 h-14 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex flex-col items-center justify-center border border-indigo-100 dark:border-indigo-800">
                            <span class="text-[10px] font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-tighter">{{ $agenda->start_date->translatedFormat('M') }}</span>
                            <span class="text-xl font-black text-indigo-900 dark:text-indigo-200 leading-none">{{ $agenda->start_date->format('d') }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-gray-900 dark:text-white line-clamp-1">{{ $agenda->title }}</h4>
                            <p class="text-[10px] text-gray-500 mt-1 line-clamp-2 leading-relaxed">{{ $agenda->description ?? $agenda->location }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-center text-gray-500">Tidak ada agenda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
