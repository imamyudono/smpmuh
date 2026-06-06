@extends('layouts.dashboard')
@section('title', 'Tahun Ajaran')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tahun Ajaran</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola tahun ajaran dan semester aktif.</p>
        </div>
        <a href="{{ route('dashboard.academic.years.create') }}" class="btn btn-primary px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Tahun Ajaran
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="p-4">Nama</th>
                        <th class="p-4">Periode</th>
                        <th class="p-4">Semester</th>
                        <th class="p-4">Kelas</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($years as $year)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="p-4 font-bold text-gray-900 dark:text-white">{{ $year->name }}</td>
                        <td class="p-4 text-sm text-gray-600 dark:text-gray-400">{{ $year->start_date->format('d M Y') }} — {{ $year->end_date->format('d M Y') }}</td>
                        <td class="p-4 text-sm text-gray-600 dark:text-gray-400">{{ $year->semesters_count }}</td>
                        <td class="p-4 text-sm text-gray-600 dark:text-gray-400">{{ $year->classes_count }}</td>
                        <td class="p-4">
                            @if($year->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="p-4 text-right flex justify-end gap-2">
                            <a href="{{ route('dashboard.academic.years.edit', $year->id) }}" class="p-2 text-primary-600 hover:bg-primary-50 rounded-lg dark:text-primary-400 dark:hover:bg-primary-900/30 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                            </a>
                            <form action="{{ route('dashboard.academic.years.destroy', $year->id) }}" method="POST" onsubmit="return confirm('Hapus tahun ajaran ini beserta semua data terkait?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg dark:text-red-400 dark:hover:bg-red-900/30 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400">Belum ada tahun ajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($years->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $years->links() }}</div>
        @endif
    </div>
</div>
@endsection
