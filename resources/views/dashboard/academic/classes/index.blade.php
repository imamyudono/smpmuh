@extends('layouts.dashboard')
@section('title', 'Manajemen Kelas')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kelas</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola kelas dan wali kelas.</p>
        </div>
        @if(!auth()->user()->hasRole('guru'))
        <a href="{{ route('dashboard.academic.classes.create') }}" class="btn btn-primary px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kelas
        </a>
        @endif
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $cls)
        <div class="group bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-700 hover:border-primary-500 transition-all duration-500 hover:-translate-y-1 relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-gradient-to-br from-primary-500/10 to-transparent rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            
            <div class="relative space-y-5">
                <!-- Header -->
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                            <span class="text-lg font-black">{{ $cls->grade_level }}</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 dark:text-white group-hover:text-primary-600 transition-colors">{{ $cls->name }}</h3>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $cls->academicYear->name ?? 'Tahun Ajaran -' }}</p>
                        </div>
                    </div>
                    
                    @if(!auth()->user()->hasRole('guru'))
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('dashboard.academic.classes.edit', $cls->id) }}" class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/30 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                        </a>
                        <form action="{{ route('dashboard.academic.classes.destroy', $cls->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>

                <!-- Teacher -->
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700">
                    <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 text-[10px] font-black">
                        {{ collect(explode(' ', $cls->homeroomTeacher->name ?? 'W K'))->map(fn($n) => substr($n, 0, 1))->take(2)->join('') }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[8px] font-black text-gray-400 uppercase tracking-tighter">Wali Kelas</p>
                        <p class="text-xs font-bold text-gray-700 dark:text-gray-300 truncate">{{ $cls->homeroomTeacher->name ?? 'Belum Ditentukan' }}</p>
                    </div>
                </div>

                <!-- Capacity Stats -->
                <div class="space-y-2">
                    <div class="flex justify-between items-end">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Kapasitas Siswa</p>
                        <p class="text-xs font-black text-gray-900 dark:text-white">
                            {{ $cls->students_count }} <span class="text-gray-400 font-bold">/ {{ $cls->capacity }}</span>
                        </p>
                    </div>
                    <div class="h-2 w-full bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden flex">
                        @php $percent = $cls->capacity > 0 ? ($cls->students_count / $cls->capacity) * 100 : 0; @endphp
                        <div class="h-full bg-gradient-to-r from-primary-500 to-indigo-600 rounded-full transition-all duration-1000" style="width: {{ min($percent, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada kelas yang dibuat.</p>
        </div>
        @endforelse
    </div>

    @if($classes->hasPages())
    <div class="mt-6">
        {{ $classes->links() }}
    </div>
    @endif
</div>
@endsection
