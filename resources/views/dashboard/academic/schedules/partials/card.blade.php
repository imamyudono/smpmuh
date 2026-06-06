<div class="group relative bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-700 hover:border-primary-500 transition-all duration-500 hover:-translate-y-1 overflow-hidden">
    <!-- Decorative Corner -->
    <div class="absolute -right-6 -top-6 w-20 h-20 bg-gradient-to-br from-primary-500/10 to-transparent rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>

    <div class="relative space-y-4">
        <!-- Time Badge -->
        <div class="flex justify-between items-center">
            <div class="px-3 py-1 rounded-full bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400 text-[10px] font-black uppercase tracking-widest border border-primary-100 dark:border-primary-800">
                <span class="flex items-center gap-1.5">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }} — {{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}
                </span>
            </div>
            
            @if(!auth()->user()->hasRole('guru'))
            <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('dashboard.academic.schedules.edit', $sch->id) }}" class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/30 rounded-xl transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                </a>
                <form action="{{ route('dashboard.academic.schedules.destroy', $sch->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
            @endif
        </div>

        <!-- Subject Info -->
        <div>
            <h4 class="text-lg font-black text-gray-900 dark:text-white group-hover:text-primary-600 transition-colors leading-tight">
                {{ $sch->subject->name ?? 'Mata Pelajaran -' }}
            </h4>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $sch->schoolClass->name ?? 'Kelas -' }}</span>
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <span class="text-[10px] font-black text-primary-500 uppercase tracking-widest">{{ $sch->room ?? 'Ruang -' }}</span>
            </div>
        </div>

        <!-- Teacher -->
        <div class="pt-4 border-t border-gray-50 dark:border-gray-700/50 flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-[10px] font-black text-gray-500 uppercase overflow-hidden">
                @if($sch->teacher)
                    {{ collect(explode(' ', $sch->teacher->name))->map(fn($n) => substr($n, 0, 1))->take(2)->join('') }}
                @else
                    ??
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-[8px] font-black text-gray-400 uppercase tracking-tighter">Guru Pengampu</p>
                <p class="text-[11px] font-bold text-gray-700 dark:text-gray-300 truncate">{{ $sch->teacher->name ?? 'Belum Ditentukan' }}</p>
            </div>
        </div>
    </div>
</div>
