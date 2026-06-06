@extends('layouts.dashboard')
@section('title', 'Portfolio Siswa — ' . ($student->user->name ?? ''))
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    {{-- Header with Glassmorphism --}}
    <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-gray-900 via-indigo-950 to-primary-900 p-8 text-white shadow-2xl shadow-indigo-500/20">
        <div class="relative z-10 flex flex-col lg:flex-row items-center gap-8">
            <div class="relative group shrink-0">
                <div class="w-40 h-40 rounded-[2rem] overflow-hidden border-4 border-white/20 shadow-2xl">
                    <img src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://ui-avatars.com/api/?name='.urlencode($student->user->name ?? 'S').'&size=200&background=random' }}" 
                         alt="{{ $student->user->name ?? '' }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="absolute -bottom-2 -right-2 w-12 h-12 rounded-2xl bg-emerald-500 border-4 border-gray-900 flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg>
                </div>
            </div>
            
            <div class="flex-1 text-center lg:text-left">
                <div class="flex flex-wrap justify-center lg:justify-start gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[10px] font-black uppercase tracking-widest">NISN: {{ $student->nisn }}</span>
                    <span class="px-3 py-1 rounded-full bg-primary-500/20 backdrop-blur-md border border-primary-500/30 text-primary-300 text-[10px] font-black uppercase tracking-widest text-white">Kelas {{ $student->class->name ?? 'N/A' }}</span>
                </div>
                <h1 class="text-4xl font-black tracking-tight mb-2">{{ $student->user->name ?? '-' }}</h1>
                <p class="text-indigo-200 font-medium opacity-80">{{ $student->user->email ?? '-' }}</p>
                
                <div class="flex flex-wrap justify-center lg:justify-start gap-6 mt-6">
                    <div class="text-center lg:text-left">
                        <p class="text-2xl font-black text-emerald-400 leading-none">{{ $student->attendances->where('status', 'present')->count() }}</p>
                        <p class="text-[10px] font-black text-indigo-300 uppercase tracking-widest mt-1 opacity-60">Kehadiran</p>
                    </div>
                    <div class="w-px h-8 bg-white/10 hidden lg:block"></div>
                    <div class="text-center lg:text-left">
                        @php $avg = $student->grades->avg('score'); @endphp
                        <p class="text-2xl font-black text-amber-400 leading-none">{{ $avg ? number_format($avg, 1) : '-' }}</p>
                        <p class="text-[10px] font-black text-indigo-300 uppercase tracking-widest mt-1 opacity-60">Rata Nilai</p>
                    </div>
                    <div class="w-px h-8 bg-white/10 hidden lg:block"></div>
                    <div class="text-center lg:text-left">
                        <p class="text-2xl font-black text-primary-400 leading-none">{{ $student->entry_year }}</p>
                        <p class="text-[10px] font-black text-indigo-300 uppercase tracking-widest mt-1 opacity-60">Tahun Masuk</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ route('dashboard.students.index') }}" class="px-6 py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-black text-xs transition-all text-center">Kembali ke List</a>
                @if(!auth()->user()->hasRole('guru'))
                <a href="{{ route('dashboard.students.edit', $student->id) }}" class="px-6 py-3 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-black text-xs transition-all shadow-xl shadow-primary-500/20 text-center">Edit Profil</a>
                @endif
            </div>
        </div>
        
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-primary-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Personal Details Column --}}
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-black text-gray-900 dark:text-white mb-6 flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span>
                    Informasi Pribadi
                </h3>
                <div class="space-y-6">
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tempat, Tanggal Lahir</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->birth_place ?? '-' }}, {{ $student->birth_date ? $student->birth_date->translatedFormat('d F Y') : '-' }}</p>
                    </div>
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jenis Kelamin</p>
                        <div class="flex items-center gap-2">
                             <span class="w-2 h-2 rounded-full {{ $student->gender == 'L' ? 'bg-blue-500' : 'bg-pink-500' }}"></span>
                             <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                    </div>
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Agama & Golongan Darah</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->religion ?? '-' }} | {{ $student->blood_type ?? '-' }}</p>
                    </div>
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Alamat Domisili</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200 leading-relaxed">{{ $student->address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-black text-gray-900 dark:text-white mb-6 flex items-center gap-3 text-amber-600">
                    <span class="w-1.5 h-6 bg-amber-500 rounded-full"></span>
                    Kontak Wali
                </h3>
                <div class="space-y-6">
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama Orang Tua / Wali</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->parent_name ?? '-' }}</p>
                    </div>
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nomor Telepon</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->parent_phone ?? '-' }}</p>
                    </div>
                    <div class="group">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Email Aktif</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $student->parent_email ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Academic & Timeline Column --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Performance Overview --}}
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-black text-gray-900 dark:text-white mb-8 flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-emerald-500 rounded-full"></span>
                    Rangkuman Akademik Terakhir
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($student->grades->take(4) as $gr)
                    <div class="p-5 bg-gray-50 dark:bg-gray-900 rounded-3xl flex items-center justify-between border border-gray-100 dark:border-gray-700">
                        <div>
                            <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mb-1">{{ $gr->subject->name ?? 'Mata Pelajaran' }}</p>
                            <p class="text-xs font-bold text-gray-400 italic">{{ $gr->semester->name ?? 'Semester' }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-gray-800 shadow-sm flex items-center justify-center font-black text-lg text-primary-600">
                            {{ round($gr->score) }}
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center text-gray-400 font-bold">Belum ada catatan nilai.</div>
                    @endforelse
                </div>
            </div>

            {{-- Attendance Timeline --}}
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-black text-gray-900 dark:text-white flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-primary-500 rounded-full"></span>
                        Riwayat Kehadiran Terbaru
                    </h3>
                </div>

                <div class="space-y-6">
                    @forelse($student->attendances->sortByDesc('date')->take(5) as $att)
                    <div class="flex items-center gap-6 group">
                        <div class="shrink-0 w-16 text-center">
                            <p class="text-sm font-black text-gray-900 dark:text-white leading-none">{{ $att->date->format('d') }}</p>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter mt-1">{{ $att->date->translatedFormat('M') }}</p>
                        </div>
                        <div class="flex-1 flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900 rounded-2xl group-hover:bg-primary-50 dark:group-hover:bg-primary-900/20 transition-all border border-transparent group-hover:border-primary-100">
                            <div>
                                <p class="text-sm font-black text-gray-800 dark:text-gray-200">{{ $att->subject->name ?? 'Kegiatan Sekolah' }}</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Jadwal Rutin</p>
                            </div>
                            @php
                                $statusMap = [
                                    'present' => ['label' => 'Hadir', 'color' => 'bg-emerald-500'],
                                    'sick' => ['label' => 'Sakit', 'color' => 'bg-indigo-500'],
                                    'excused' => ['label' => 'Izin', 'color' => 'bg-blue-500'],
                                    'absent' => ['label' => 'Alpa', 'color' => 'bg-red-500'],
                                    'late' => ['label' => 'Telat', 'color' => 'bg-amber-500'],
                                ];
                                $s = $statusMap[$att->status] ?? ['label' => $att->status, 'color' => 'bg-gray-500'];
                            @endphp
                            <div class="px-3 py-1 rounded-lg {{ $s['color'] }} text-white text-[9px] font-black tracking-widest uppercase">
                                {{ $s['label'] }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-12 text-center text-gray-400 font-bold italic">Belum ada riwayat kehadiran.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
