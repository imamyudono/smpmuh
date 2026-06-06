@extends('layouts.dashboard')
@section('title', 'Penilaian Siswa')
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    {{-- Header Section --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-700 p-8 text-white shadow-2xl shadow-emerald-500/20">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight">Pengelolaan Nilai Siswa</h1>
                <p class="text-emerald-100 mt-2 font-medium opacity-90">Kelola data penilaian, tugas, dan ujian secara massal dengan penghitungan otomatis.</p>
            </div>
            @if(auth()->user()->hasRole('guru'))
            <a href="{{ route('dashboard.grades.weights.index') }}" class="group bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-white/20 font-black px-6 py-4 rounded-2xl flex items-center gap-2 transition-all shadow-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4v2m0-6V4"/></svg>
                Atur Bobot Nilai
            </a>
            @endif
        </div>
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <form method="GET" action="{{ route('dashboard.grades.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Pilih Kelas</label>
                <select name="class_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Mata Pelajaran</label>
                <select name="subject_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Semester</label>
                <select name="semester_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                    @foreach($semesters as $sem)
                        <option value="{{ $sem->id }}" {{ request('semester_id', \App\Models\Semester::current()->id ?? '') == $sem->id ? 'selected' : '' }}>{{ $sem->academicYear->year }} — {{ $sem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-gray-900 dark:bg-emerald-600 hover:bg-gray-800 dark:hover:bg-emerald-700 text-white font-black py-3 rounded-2xl transition-all shadow-xl shadow-gray-900/10">
                    Tampilkan Data
                </button>
            </div>
        </form>
    </div>

    @if($isBulk && count($students) > 0)
    {{-- Summary Stats for Selection --}}
    @php
        $scoresPresent = collect($existingGrades)->count();
        $totalStudents = $students->count();
        $gradingProgress = ($totalStudents > 0) ? round(($scoresPresent / $totalStudents) * 100) : 0;
        
        $allFinalGrades = [];
        foreach($students as $st) {
            $attScore = $attendanceScores[$st->id] ?? 100;
            $daily = $existingGrades[$st->id]['daily'] ?? 0;
            $task = $existingGrades[$st->id]['assignment'] ?? 0;
            $uts = $existingGrades[$st->id]['uts'] ?? 0;
            $uas = $existingGrades[$st->id]['uas'] ?? 0;
            $allFinalGrades[] = (
                ($attScore * $weights->weight_attendance) +
                ($daily * $weights->weight_daily) +
                ($task * $weights->weight_assignment) +
                ($uts * $weights->weight_uts) +
                ($uas * $weights->weight_uas)
            ) / 100;
        }
        $avgFinal = count($allFinalGrades) > 0 ? array_sum($allFinalGrades) / count($allFinalGrades) : 0;
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">{{ $gradingProgress }}%</div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Progress Nilai</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">{{ $scoresPresent }} / {{ $totalStudents }} Siswa</p>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-black">{{ number_format($avgFinal, 1) }}</div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Rata-rata Kelas</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">Standar Kelas Ajar</p>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-50 text-primary-600 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">Input Massal Aktif</p>
            </div>
        </div>
    </div>

    <form action="{{ route('dashboard.grades.bulk-store') }}" method="POST" class="space-y-8">
        @csrf
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
        <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
        <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">

        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden relative">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">No</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Presensi (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Harian</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Tugas</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">UTS</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">UAS</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center bg-gray-50/30">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($students as $index => $st)
                        @php
                            $attScore = $attendanceScores[$st->id] ?? 100;
                            $daily = $existingGrades[$st->id]['daily'] ?? 0;
                            $task = $existingGrades[$st->id]['assignment'] ?? 0;
                            $uts = $existingGrades[$st->id]['uts'] ?? 0;
                            $uas = $existingGrades[$st->id]['uas'] ?? 0;
                            $finalGrade = (
                                ($attScore * $weights->weight_attendance) +
                                ($daily * $weights->weight_daily) +
                                ($task * $weights->weight_assignment) +
                                ($uts * $weights->weight_uts) +
                                ($uas * $weights->weight_uas)
                            ) / 100;
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="p-6 text-xs font-black text-gray-400">{{ $index + 1 }}</td>
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-primary-50 flex items-center justify-center font-black text-primary-600">
                                        {{ substr($st->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-900 dark:text-white">{{ $st->user->name }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 font-mono">{{ $st->nisn }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6 text-center">
                                <span class="text-sm font-black {{ $attScore < 75 ? 'text-red-500' : 'text-gray-700 dark:text-gray-300' }}">
                                    {{ number_format($attScore, 0) }}%
                                </span>
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" step="0.01" name="grades[{{ $st->id }}][daily]" value="{{ $daily }}" class="w-16 px-2 py-2 rounded-xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" step="0.01" name="grades[{{ $st->id }}][assignment]" value="{{ $task }}" class="w-16 px-2 py-2 rounded-xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" step="0.01" name="grades[{{ $st->id }}][uts]" value="{{ $uts }}" class="w-16 px-2 py-2 rounded-xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" step="0.01" name="grades[{{ $st->id }}][uas]" value="{{ $uas }}" class="w-16 px-2 py-2 rounded-xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                            </td>
                            <td class="p-6 text-center bg-gray-50/30">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-600 text-white font-black text-sm shadow-xl shadow-indigo-500/30">
                                    {{ number_format($finalGrade, 1) }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end sticky bottom-6 z-20">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-12 py-5 rounded-[2rem] transition-all shadow-2xl shadow-emerald-500/40 transform hover:-translate-y-1 active:scale-95">
                Simpan Semua Nilai
            </button>
        </div>
    </form>
    @elseif($isBulk)
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-20 text-center border-2 border-dashed border-gray-100 dark:border-gray-700">
        <h3 class="text-xl font-black text-gray-900 dark:text-white">Tidak Ada Siswa</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-2">Belum ada siswa terdaftar di kelas pilihan Anda.</p>
    </div>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-20 text-center border-2 border-dashed border-gray-100 dark:border-gray-700">
        <div class="w-20 h-20 bg-emerald-50 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-500">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <h3 class="text-xl font-black text-gray-900 dark:text-white">Siap Untuk Penilaian?</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-sm mx-auto font-medium">Silakan pilih kelas, mata pelajaran, dan semester pada filter di atas untuk memulai input nilai massal.</p>
    </div>
    @endif
</div>
@endsection
