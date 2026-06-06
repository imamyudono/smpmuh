@extends('layouts.dashboard')
@section('title', 'Mata Pelajaran')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Mata Pelajaran</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola daftar mata pelajaran dan pengampu.</p>
        </div>
        @if(!auth()->user()->hasRole('guru'))
        <a href="{{ route('dashboard.academic.subjects.create') }}" class="btn btn-primary px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Mapel
        </a>
        @endif
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mata Pelajaran</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Tingkat</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Guru Pengampu</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">SKS</th>
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Status</th>
                        @if(!auth()->user()->hasRole('guru'))
                        <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    @forelse($subjects as $sub)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-900/30 transition-all duration-300">
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-primary-500/20 group-hover:scale-110 transition-transform">
                                    @php
                                        $name = strtolower($sub->name);
                                        $icon = 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'; // default book
                                        if(str_contains($name, 'ipa') || str_contains($name, 'sains') || str_contains($name, 'biology')) $icon = 'M19.423 15.641a7 7 0 00-9.426-9.426m2.422 4.422L6 14.828v1a2 2 0 002 2h1a2 2 0 002-2v-1l4.422-4.422L19.423 15.641z';
                                        if(str_contains($name, 'matematika')) $icon = 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 13h.01M12 13h.01M15 13h.01M12 17h.01M12 7v5m0 5h.01';
                                        if(str_contains($name, 'inggris') || str_contains($name, 'bahasa')) $icon = 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129';
                                    @endphp
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black text-gray-400 font-mono uppercase tracking-tighter mb-0.5">{{ $sub->code }}</span>
                                    <h4 class="text-sm font-black text-gray-900 dark:text-white">{{ $sub->name }}</h4>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-center">
                            <span class="inline-flex px-3 py-1 rounded-xl text-[10px] font-black bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 uppercase tracking-widest border border-indigo-100 dark:border-indigo-800">
                                {{ $sub->grade_level === 'all' ? 'Semua' : $sub->grade_level }}
                            </span>
                        </td>
                        <td class="p-6">
                            @if($sub->teacher)
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-[10px] font-black text-gray-500 uppercase">
                                        {{ collect(explode(' ', $sub->teacher->name))->map(fn($n) => substr($n, 0, 1))->take(2)->join('') }}
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 dark:text-gray-300">{{ $sub->teacher->name }}</span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-gray-400 italic font-serif">Belum Ada Pengampu</span>
                            @endif
                        </td>
                        <td class="p-6 text-center">
                            <span class="text-xs font-black text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-lg">{{ $sub->credits }}</span>
                        </td>
                        <td class="p-6 text-center">
                            @if($sub->is_active)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400 uppercase tracking-widest border border-emerald-100 dark:border-emerald-800">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-gray-50 text-gray-400 dark:bg-gray-800 dark:text-gray-500 uppercase tracking-widest border border-gray-100 dark:border-gray-700">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        @if(!auth()->user()->hasRole('guru'))
                        <td class="p-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('dashboard.academic.subjects.edit', $sub->id) }}" class="p-2.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/30 rounded-xl transition-all shadow-sm hover:shadow-primary-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                                </a>
                                <form action="{{ route('dashboard.academic.subjects.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-all shadow-sm hover:shadow-red-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasRole('guru') ? 5 : 6 }}" class="p-12 text-center">
                            <p class="text-sm font-bold text-gray-400">Belum ada mata pelajaran.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subjects->hasPages())
        <div class="px-8 py-6 bg-gray-50/50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700">
            {{ $subjects->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
