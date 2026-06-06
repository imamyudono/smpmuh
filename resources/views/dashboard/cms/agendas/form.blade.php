@extends('layouts.dashboard')

@section('title', isset($agenda) ? 'Edit Agenda' : 'Tambah Agenda')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.agendas.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Agenda
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($agenda) ? 'Edit Agenda' : 'Tambah Agenda Baru' }}</h1>
    </div>

    <form action="{{ isset($agenda) ? route('dashboard.cms.agendas.update', $agenda->id) : route('dashboard.cms.agendas.store') }}" 
          method="POST" class="space-y-6">
        @csrf
        @if(isset($agenda))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Agenda --}}
                <div class="col-span-full">
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama / Judul Kegiatan</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $agenda->title ?? '') }}" 
                           placeholder="Misal: Rapat Pleno Guru, Pembagian Rapor Semester Ganjil"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" 
                              placeholder="Detail kegiatan..."
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $agenda->description ?? '') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Lokasi --}}
                <div class="col-span-full">
                    <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lokasi</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $agenda->location ?? '') }}" 
                           placeholder="Misal: Ruang Guru, Aula Sekolah, Online (Zoom)"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                    @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tanggal Mulai --}}
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal & Waktu Mulai</label>
                    <input type="datetime-local" name="start_date" id="start_date" 
                           value="{{ old('start_date', isset($agenda) ? \Carbon\Carbon::parse($agenda->start_date)->format('Y-m-d\TH:i') : '') }}" 
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tanggal Selesai --}}
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal & Waktu Selesai (Opsional)</label>
                    <input type="datetime-local" name="end_date" id="end_date" 
                           value="{{ old('end_date', isset($agenda) && $agenda->end_date ? \Carbon\Carbon::parse($agenda->end_date)->format('Y-m-d\TH:i') : '') }}" 
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tipe Agenda --}}
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe Agenda</label>
                    <select name="type" id="type" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="event" {{ old('type', $agenda->type ?? '') === 'event' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="meeting" {{ old('type', $agenda->type ?? '') === 'meeting' ? 'selected' : '' }}>Rapat</option>
                        <option value="holiday" {{ old('type', $agenda->type ?? '') === 'holiday' ? 'selected' : '' }}>Libur</option>
                        <option value="exam" {{ old('type', $agenda->type ?? '') === 'exam' ? 'selected' : '' }}>Ujian</option>
                    </select>
                </div>

                {{-- Status Publik --}}
                <div class="flex items-center gap-2 mt-8">
                    <input type="checkbox" name="is_public" id="is_public" value="1" 
                           {{ old('is_public', $agenda->is_public ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_public" class="text-sm font-medium text-gray-700 dark:text-gray-300">Tampilkan di Website Publik</label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($agenda) ? 'Simpan Perubahan' : 'Tambah Agenda' }}
            </button>
        </div>
    </form>
</div>
@endsection
