@extends('layouts.dashboard')
@section('title', isset($year) ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.academic.years.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($year) ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran Baru' }}</h1>
    </div>

    <form action="{{ isset($year) ? route('dashboard.academic.years.update', $year->id) : route('dashboard.academic.years.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($year)) @method('PUT') @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Tahun Ajaran</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $year->name ?? '') }}" placeholder="Contoh: 2025/2026"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', isset($year) ? $year->start_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Berakhir</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', isset($year) ? $year->end_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-2 mt-4">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $year->is_active ?? false) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Aktifkan tahun ajaran ini</label>
                </div>
            </div>
            @if(!isset($year))
            <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800">
                <p class="text-sm text-blue-700 dark:text-blue-300"><strong>Info:</strong> Sistem akan otomatis membuat 2 semester (Ganjil & Genap) saat tahun ajaran disimpan.</p>
            </div>
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($year) ? 'Simpan Perubahan' : 'Buat Tahun Ajaran' }}
            </button>
        </div>
    </form>
</div>
@endsection
