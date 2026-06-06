@extends('layouts.dashboard')
@section('title', 'Rekap Presensi')
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    {{-- Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 to-primary-700 p-8 text-white shadow-2xl shadow-indigo-500/20">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight">Rekap Presensi Siswa</h1>
                <p class="text-indigo-100 mt-2 font-medium opacity-90">Laporan kehadiran siswa per kelas dan mata pelajaran.</p>
            </div>
            <a href="{{ route('dashboard.attendance.create') }}" class="group bg-white text-indigo-700 hover:bg-indigo-50 font-black px-6 py-4 rounded-2xl flex items-center gap-2 transition-all shadow-xl">
                <svg class="w-5 h-5 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Catat Kehadiran Baru
            </a>
        </div>
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    {{-- Filters --}}
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div class="relative">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Filter Tanggal</label>
                <div class="relative">
                    <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                </div>
            </div>
            <div class="relative">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Pilih Kelas</label>
                <select name="class_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all appearance-none">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center justify-end">
                @if(request()->hasAny(['date', 'class_id']))
                    <a href="{{ route('dashboard.attendance.index') }}" class="text-xs font-black text-red-500 hover:text-red-600 bg-red-50 dark:bg-red-900/20 px-4 py-2 rounded-xl transition-all">Hapus Semua Filter</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Content Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden relative">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Kelas</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Jadwal & Mapel</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status Kehadiran</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($rekap as $row)
                    <tr class="group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all duration-300">
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 flex items-center justify-center font-black">
                                    {{ substr($row->class_name, 0, 1) }}
                                </div>
                                <span class="font-black text-gray-900 dark:text-white">{{ $row->class_name }}</span>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex flex-col gap-1">
                                <span class="px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 text-xs font-black inline-block self-start">
                                    {{ $row->subject_name ?? 'Lainnya' }}
                                </span>
                                <span class="text-xs font-bold text-gray-400 ml-1">
                                    {{ \Carbon\Carbon::parse($row->date)->translatedFormat('l, d M Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center justify-center gap-6">
                                <div class="text-center">
                                    <p class="text-sm font-black text-emerald-600">{{ $row->count_present }}</p>
                                    <p class="text-[8px] font-black text-gray-400 uppercase tracking-tighter">Hadir</p>
                                </div>
                                <div class="w-px h-6 bg-gray-100 dark:bg-gray-700"></div>
                                <div class="text-center">
                                    <p class="text-sm font-black {{ $row->count_not_present > 0 ? 'text-red-500' : 'text-gray-400' }}">{{ $row->count_not_present }}</p>
                                    <p class="text-[8px] font-black text-gray-400 uppercase tracking-tighter">Alpa/Izin</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-right">
                            <a href="{{ route('dashboard.attendance.create', ['class_id' => $row->class_id, 'subject_id' => $row->subject_id, 'date' => $row->date]) }}" class="inline-flex items-center px-5 py-2.5 rounded-2xl bg-gray-900 text-white dark:bg-indigo-600 dark:hover:bg-indigo-700 text-xs font-black transition-all hover:translate-x-1 shadow-lg shadow-gray-900/10">
                                Edit / Detail
                                <svg class="w-3.5 h-3.5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 rounded-full bg-gray-50 dark:bg-gray-900 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <p class="font-bold text-gray-500 dark:text-gray-400">Belum ada data presensi yang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rekap->hasPages())
        <div class="px-8 py-6 border-t border-gray-100 dark:border-gray-700">
            {{ $rekap->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
