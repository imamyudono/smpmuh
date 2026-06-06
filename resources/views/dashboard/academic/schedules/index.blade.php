@php $dayLabels = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu']; @endphp
@extends('layouts.dashboard')
@section('title', 'Jadwal Pelajaran')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Jadwal Pelajaran</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola jadwal kelas per semester.</p>
        </div>
        @if(!auth()->user()->hasRole('guru'))
        <a href="{{ route('dashboard.academic.schedules.create') }}" class="btn btn-primary px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal
        </a>
        @endif
    </div>
    <div x-data="{ activeView: 'tabs', activeDay: {{ date('N') }} }" class="space-y-6">
        <!-- Control Header -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 bg-white dark:bg-gray-800 p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-100 dark:border-gray-700">
            <form method="GET" class="flex flex-wrap gap-4 flex-1">
                <div class="relative group">
                    <select name="class_id" onchange="this.form.submit()" class="pl-10 pr-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none appearance-none min-w-[180px]">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="relative group">
                    <select name="semester_id" onchange="this.form.submit()" class="pl-10 pr-4 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-sm font-bold focus:ring-4 focus:ring-primary-500/10 outline-none appearance-none min-w-[220px]">
                        <option value="">Semua Semester</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ request('semester_id') == $sem->id ? 'selected' : '' }}>{{ $sem->academicYear->name ?? '' }} — {{ $sem->name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </form>

            <div class="flex h-12 p-1 bg-gray-100 dark:bg-gray-900 rounded-2xl w-full lg:w-auto">
                <button @click="activeView = 'tabs'" :class="activeView === 'tabs' ? 'bg-white dark:bg-gray-800 text-primary-600 shadow-sm' : 'text-gray-500'" class="flex-1 lg:px-6 flex items-center justify-center gap-2 rounded-xl text-xs font-black transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    Tab Harian
                </button>
                <button @click="activeView = 'timeline'" :class="activeView === 'timeline' ? 'bg-white dark:bg-gray-800 text-primary-600 shadow-sm' : 'text-gray-500'" class="flex-1 lg:px-6 flex items-center justify-center gap-2 rounded-xl text-xs font-black transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Timeline
                </button>
            </div>
        </div>

        <!-- Tab Day Selector -->
        <div x-show="activeView === 'tabs'" x-transition class="flex space-x-2 overflow-x-auto pb-2 scrollbar-none">
            @foreach($dayLabels as $id => $label)
                <button @click="activeDay = {{ $id }}" 
                        :class="activeDay === {{ $id }} ? 'bg-primary-600 text-white border-primary-600 shadow-lg shadow-primary-500/30' : 'bg-white dark:bg-gray-800 text-gray-500 border-gray-100 dark:border-gray-700 hover:border-primary-500'" 
                        class="px-6 py-3 rounded-2xl border text-sm font-black transition-all whitespace-nowrap">
                    {{ $label }}
                    @php $count = $schedules->where('day_of_week', $id)->count(); @endphp
                    @if($count > 0)
                        <span :class="activeDay === {{ $id }} ? 'bg-white text-primary-600' : 'bg-gray-100 dark:bg-gray-700 text-gray-500'" class="ml-2 px-1.5 py-0.5 rounded-lg text-[10px]">
                            {{ $count }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <!-- Schedule Container -->
        <div class="relative">
            <!-- TABS VIEW -->
            <div x-show="activeView === 'tabs'" x-transition class="space-y-4">
                @foreach($dayLabels as $id => $label)
                    <div x-show="activeDay === {{ $id }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse($schedules->where('day_of_week', $id) as $sch)
                            @include('dashboard.academic.schedules.partials.card', ['sch' => $sch])
                        @empty
                            <div class="col-span-full py-20 text-center bg-white dark:bg-gray-800 rounded-[2rem] border-2 border-dashed border-gray-100 dark:border-gray-700">
                                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Tidak ada jadwal untuk hari {{ $label }}</p>
                            </div>
                        @endforelse
                    </div>
                @endforeach
            </div>

            <!-- TIMELINE VIEW -->
            <div x-show="activeView === 'timeline'" x-transition class="space-y-12 relative px-4">
                <!-- Vertical Line -->
                <div class="absolute left-1/2 top-4 bottom-4 w-px bg-gray-100 dark:bg-gray-700 hidden lg:block"></div>

                @foreach($dayLabels as $id => $label)
                    @php $daySchedules = $schedules->where('day_of_week', $id); @endphp
                    @if($daySchedules->isNotEmpty())
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="h-px flex-1 bg-gray-100 dark:bg-gray-700"></div>
                                <h3 class="px-6 py-2 rounded-full bg-gray-900 text-white dark:bg-indigo-600 text-[10px] font-black uppercase tracking-[0.2em] shadow-lg">{{ $label }}</h3>
                                <div class="h-px flex-1 bg-gray-100 dark:bg-gray-700"></div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                                @foreach($daySchedules as $sch)
                                    @include('dashboard.academic.schedules.partials.card', ['sch' => $sch])
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
                
                @if($schedules->isEmpty())
                    <div class="py-20 text-center bg-white dark:bg-gray-800 rounded-[2rem] border-2 border-dashed border-gray-100 dark:border-gray-700">
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Belum ada jadwal yang diunggah.</p>
                    </div>
                @endif
            </div>
        </div>

        @if($schedules->hasPages())
        <div class="mt-6">
            {{ $schedules->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
