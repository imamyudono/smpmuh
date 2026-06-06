@extends('layouts.dashboard')

@section('title', 'Detail Guru & Staf — ' . ($teacher->user->name ?? ''))

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
        <div>
            <a href="{{ route('dashboard.cms.teachers.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Data Guru
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">Profil Tenaga Pendidik</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('dashboard.cms.teachers.edit', $teacher->id) }}" class="px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors font-medium text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                Edit Profil
            </a>
            <form action="{{ route('dashboard.cms.teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data pegawai ini?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-xl flex items-center gap-2 text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 transition-colors font-medium text-sm border border-red-200 dark:border-red-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="h-24 bg-gradient-to-r from-amber-500 to-primary-600"></div>
        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row items-start gap-4 -mt-12">
                <div class="w-24 h-24 rounded-2xl overflow-hidden bg-white dark:bg-gray-700 border-4 border-white dark:border-gray-800 shadow-lg shrink-0">
                    <img src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : 'https://ui-avatars.com/api/?name='.urlencode($teacher->user->name ?? 'G').'&size=200&background=random' }}" 
                         alt="{{ $teacher->user->name ?? '' }}" class="w-full h-full object-cover">
                </div>
                <div class="pt-2 sm:pt-14 w-full flex flex-col sm:flex-row justify-between items-start gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            {{ $teacher->user->name ?? '-' }}
                            @if($teacher->is_active)
                                <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            @endif
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $teacher->user->email ?? '-' }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400">
                                {{ strtoupper($teacher->status) }}
                            </span>
                            @if($teacher->education_level)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                    {{ $teacher->education_level }}
                                </span>
                            @endif
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                {{ $teacher->subject_specialty ?: 'Guru Umum' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Identitas Kepegawaian --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 h-full">
            <h3 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Data Kepegawaian
            </h3>
            <dl class="space-y-3">
                @foreach([
                    'NIP' => $teacher->nip ?? '-',
                    'NUPTK' => $teacher->nuptk ?? '-',
                    'Pendidikan' => $teacher->education_level ?? '-',
                    'Status' => strtoupper($teacher->status),
                    'Spesialisasi' => $teacher->subject_specialty ?? '-',
                    'Tgl Bergabung' => $teacher->join_date ? $teacher->join_date->translatedFormat('d F Y') : '-',
                ] as $label => $value)
                <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-gray-700/50 last:border-0">
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</dt>
                    <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Data Pribadi --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 h-full">
            <h3 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                Data Pribadi
            </h3>
            <dl class="space-y-3">
                @foreach([
                    'Jenis Kelamin' => $teacher->gender === 'L' ? 'Laki-laki' : ($teacher->gender === 'P' ? 'Perempuan' : '-'),
                    'TTL' => ($teacher->birth_place ?? '-') . ', ' . ($teacher->birth_date ? $teacher->birth_date->translatedFormat('d F Y') : '-'),
                    'Agama' => $teacher->religion ?? '-',
                    'Nomor HP/WA' => $teacher->phone ?? '-',
                    'Alamat' => $teacher->address ?? '-',
                ] as $label => $value)
                <div class="flex justify-between items-start py-2 border-b border-gray-50 dark:border-gray-700/50 last:border-0">
                    <dt class="text-sm text-gray-500 dark:text-gray-400 shrink-0">{{ $label }}</dt>
                    <dd class="text-sm font-semibold text-gray-900 dark:text-white text-right max-w-[200px]">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Hubungan Akademik (Schedules/Subjects) --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Ringkasan Tugas Akademik
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Wali Kelas -->
                <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Tugas Wali Kelas</div>
                    @if($teacher->homeroomClass)
                        <div class="font-bold text-lg text-primary-600 dark:text-primary-400">{{ $teacher->homeroomClass->name }}</div>
                        <a href="{{ route('dashboard.academic.classes.show', $teacher->homeroomClass->id) }}" class="text-xs text-primary-600 hover:text-primary-700 mt-2 inline-block">Lihat Kelas &rarr;</a>
                    @else
                        <div class="font-semibold text-gray-900 dark:text-white">-</div>
                    @endif
                </div>
                
                <!-- Mapel yang diajarkan -->
                <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Mata Pelajaran</div>
                    <div class="font-bold text-lg text-primary-600 dark:text-primary-400">{{ $teacher->subjects->count() }} Mapel</div>
                </div>

                <!-- Total Sesi Jadwal -->
                <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jadwal Mengajar</div>
                    <div class="font-bold text-lg text-primary-600 dark:text-primary-400">{{ $teacher->schedules->count() }} Sesi / Minggu</div>
                    @if($teacher->schedules->count() > 0)
                        <a href="{{ route('dashboard.academic.schedules.index', ['teacher_id' => $teacher->user_id]) }}" class="text-xs text-primary-600 hover:text-primary-700 mt-2 inline-block">Lihat Penugasan &rarr;</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
