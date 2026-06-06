@extends('layouts.dashboard')
@section('title', 'Catat Presensi')
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-gray-900 dark:text-white">Input Presensi Siswa</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Lakukan pencatatan hadir, izin, sakit, atau alpa secara massal.</p>
        </div>
        <a href="{{ route('dashboard.attendance.index') }}" class="px-6 py-3 rounded-2xl bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-black hover:bg-gray-200 transition-all">
            Kembali ke Rekap
        </a>
    </div>

    {{-- Filter / Selection Panel --}}
    <form method="GET" class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-sm border border-gray-100 dark:border-gray-700 grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Tanggal</label>
            <input type="date" name="date" value="{{ request('date', today()->toDateString()) }}" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none">
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Kelas</label>
            <select name="class_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Mata Pelajaran</label>
            <select name="subject_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none">
                <option value="">-- Pilih Mapel --</option>
                @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-black py-3 rounded-2xl transition-all shadow-xl shadow-primary-500/20">
            Tampilkan Siswa
        </button>
    </form>

    @if($errors->any())
    <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-2xl p-6 shadow-sm mb-8 flex gap-4">
        <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <h4 class="font-black text-red-800 dark:text-red-400">Terjadi Kesalahan</h4>
            @foreach($errors->all() as $error)
                <p class="text-sm text-red-700 dark:text-red-300">{{ $error }}</p>
            @endforeach
        </div>
    </div>
    @endif

    @if(count($students) > 0)
    <form action="{{ route('dashboard.attendance.store') }}" method="POST" class="space-y-8">
        @csrf
        <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
        <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
        <input type="hidden" name="is_bulk" value="1">

        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden relative">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Siswa</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($students as $st)
                        @php 
                            $current = 'present';
                            if (isset($existingAttendances) && is_array($existingAttendances) && isset($existingAttendances[$st->id])) {
                                $current = $existingAttendances[$st->id];
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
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
                            <td class="p-6">
                                <div class="flex items-center justify-center gap-3">
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="attendances[{{ $st->id }}][status]" value="present" class="hidden peer" {{ $current == 'present' ? 'checked' : '' }}>
                                        <div class="px-6 py-2.5 rounded-2xl border-2 border-transparent bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 font-black text-[10px] uppercase tracking-widest peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-emerald-500/30 transition-all group-hover:scale-105 active:scale-95">Hadir</div>
                                    </label>
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="attendances[{{ $st->id }}][status]" value="late" class="hidden peer" {{ $current == 'late' ? 'checked' : '' }}>
                                        <div class="px-6 py-2.5 rounded-2xl border-2 border-transparent bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 font-black text-[10px] uppercase tracking-widest peer-checked:bg-amber-500 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-amber-500/30 transition-all group-hover:scale-105 active:scale-95">Telat</div>
                                    </label>
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="attendances[{{ $st->id }}][status]" value="sick" class="hidden peer" {{ $current == 'sick' ? 'checked' : '' }}>
                                        <div class="px-6 py-2.5 rounded-2xl border-2 border-transparent bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 font-black text-[10px] uppercase tracking-widest peer-checked:bg-indigo-500 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-indigo-500/30 transition-all group-hover:scale-105 active:scale-95">Sakit</div>
                                    </label>
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="attendances[{{ $st->id }}][status]" value="excused" class="hidden peer" {{ $current == 'excused' ? 'checked' : '' }}>
                                        <div class="px-6 py-2.5 rounded-2xl border-2 border-transparent bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 font-black text-[10px] uppercase tracking-widest peer-checked:bg-blue-500 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-blue-500/30 transition-all group-hover:scale-105 active:scale-95">Izin</div>
                                    </label>
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="attendances[{{ $st->id }}][status]" value="absent" class="hidden peer" {{ $current == 'absent' ? 'checked' : '' }}>
                                        <div class="px-6 py-2.5 rounded-2xl border-2 border-transparent bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 font-black text-[10px] uppercase tracking-widest peer-checked:bg-red-500 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-red-500/30 transition-all group-hover:scale-105 active:scale-95">Alpa</div>
                                    </label>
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
                Simpan Presensi Hari Ini
            </button>
        </div>
    </form>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-20 text-center border-2 border-dashed border-gray-100 dark:border-gray-700">
        <div class="w-20 h-20 bg-gray-50 dark:bg-gray-900 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-400">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <h4 class="text-xl font-black text-gray-900 dark:text-white">Siap Untuk Absensi?</h4>
        <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-sm mx-auto font-medium">Silakan pilih tanggal, kelas, dan mata pelajaran untuk melihat daftar siswa.</p>
    </div>
    @endif
</div>
@endsection
