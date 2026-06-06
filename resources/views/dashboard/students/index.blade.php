@extends('layouts.dashboard')
@section('title', 'Manajemen Siswa')
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    {{-- Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-600 to-indigo-700 p-8 text-white shadow-2xl shadow-primary-500/20">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight">Data Peserta Didik</h1>
                <p class="text-primary-100 mt-2 font-medium opacity-90">Kelola informasi lengkap seluruh siswa kelas ampu dan ajar Anda.</p>
            </div>
            @if(!auth()->user()->hasRole('guru'))
            <a href="{{ route('dashboard.students.create') }}" class="group bg-white text-primary-700 hover:bg-primary-50 font-black px-6 py-4 rounded-2xl flex items-center gap-2 transition-all shadow-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Registrasi Siswa Baru
            </a>
            @endif
        </div>
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <form method="GET" action="{{ route('dashboard.students.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div class="md:col-span-2 relative">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Cari Siswa</label>
                <div class="relative group">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama, NISN, atau NIS..." 
                           class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 focus:ring-4 focus:ring-primary-500/10 outline-none transition-all font-medium">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Berdasarkan Kelas</label>
                <select name="class_id" class="w-full px-4 py-3.5 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none transition-all">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-gray-900 text-white font-black py-3.5 rounded-2xl hover:bg-black transition-all shadow-xl shadow-gray-900/10">Saring</button>
                @if(request()->hasAny(['search', 'class_id', 'status']))
                <a href="{{ route('dashboard.students.index') }}" class="p-3.5 bg-gray-100 dark:bg-gray-700 rounded-2xl text-gray-400 hover:text-red-500 transition-all"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></a>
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
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Identitas Siswa</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Akademik</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($students as $student)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-all duration-300">
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden ring-4 ring-gray-50 dark:ring-gray-900 shadow-sm shrink-0">
                                    <img src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://ui-avatars.com/api/?name='.urlencode($student->user->name ?? 'S').'\&background=random' }}" 
                                         alt="{{ $student->user->name ?? '' }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <div class="font-black text-gray-900 dark:text-white group-hover:text-primary-600 transition-colors uppercase tracking-tight">{{ $student->user->name ?? '-' }}</div>
                                    <div class="text-xs font-bold text-gray-400 mt-0.5">{{ $student->user->email ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex flex-col gap-2">
                                <span class="px-3 py-1 rounded-xl bg-primary-50 text-primary-700 dark:bg-primary-900/30 dark:text-primary-400 text-[10px] font-black inline-block self-start border border-primary-100 dark:border-primary-800 uppercase tracking-widest">Kelas {{ $student->class->name ?? 'N/A' }}</span>
                                <div class="text-xs font-bold text-gray-500 ml-1">NISN: <span class="font-mono text-gray-900 dark:text-gray-300">{{ $student->nisn }}</span></div>
                            </div>
                        </td>
                        <td class="p-6 text-center">
                            @php
                                $statusMap = [
                                    'active' => ['label' => 'AKTIF', 'color' => 'bg-emerald-500'],
                                    'graduated' => ['label' => 'LULUS', 'color' => 'bg-blue-500'],
                                    'transfer' => ['label' => 'PINDAH', 'color' => 'bg-amber-500'],
                                    'dropout' => ['label' => 'KELUAR', 'color' => 'bg-red-500'],
                                ];
                                $s = $statusMap[$student->status] ?? ['label' => strtoupper($student->status), 'color' => 'bg-gray-500'];
                            @endphp
                            <div class="inline-flex items-center px-4 py-1.5 rounded-full {{ $s['color'] }} text-white text-[10px] font-black tracking-widest shadow-lg shadow-gray-400/20">
                                {{ $s['label'] }}
                            </div>
                        </td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('dashboard.students.show', $student->id) }}" class="w-10 h-10 rounded-2xl bg-gray-100 hover:bg-primary-600 hover:text-white text-gray-600 flex items-center justify-center transition-all shadow-sm" title="Profil Lengkap">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </a>
                                @if(!auth()->user()->hasRole('guru'))
                                <a href="{{ route('dashboard.students.edit', $student->id) }}" class="w-10 h-10 rounded-2xl bg-gray-100 hover:bg-amber-500 hover:text-white text-gray-600 flex items-center justify-center transition-all shadow-sm" title="Ubah Data">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-24 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <p class="font-bold text-gray-500">Tidak menemukan data siswa.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
        <div class="px-8 py-6 border-t border-gray-100 dark:border-gray-700">
            {{ $students->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
