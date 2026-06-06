@extends('layouts.dashboard')
@section('title', isset($subject) ? 'Edit Mapel' : 'Tambah Mapel')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.academic.subjects.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($subject) ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran Baru' }}</h1>
    </div>
    <form action="{{ isset($subject) ? route('dashboard.academic.subjects.update', $subject->id) : route('dashboard.academic.subjects.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($subject)) @method('PUT') @endif
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Mata Pelajaran</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $subject->name ?? '') }}" placeholder="Contoh: Matematika"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode Mapel</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $subject->code ?? '') }}" placeholder="Contoh: MTK"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all font-mono" required>
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="grade_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tingkat Kelas</label>
                    <select name="grade_level" id="grade_level" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="all" {{ old('grade_level', $subject->grade_level ?? 'all') === 'all' ? 'selected' : '' }}>Semua Tingkat</option>
                        <option value="VII" {{ old('grade_level', $subject->grade_level ?? '') === 'VII' ? 'selected' : '' }}>VII</option>
                        <option value="VIII" {{ old('grade_level', $subject->grade_level ?? '') === 'VIII' ? 'selected' : '' }}>VIII</option>
                        <option value="IX" {{ old('grade_level', $subject->grade_level ?? '') === 'IX' ? 'selected' : '' }}>IX</option>
                    </select>
                </div>
                <div>
                    <label for="teacher_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Guru Pengampu</label>
                    <select name="teacher_id" id="teacher_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">-- Belum ditentukan --</option>
                        @foreach($teachers as $tc)
                            <option value="{{ $tc->id }}" {{ old('teacher_id', $subject->teacher_id ?? '') == $tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="credits" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jam Pelajaran / Minggu</label>
                    <input type="number" name="credits" id="credits" value="{{ old('credits', $subject->credits ?? 2) }}" min="1" max="10"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                </div>
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="2"
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $subject->description ?? '') }}</textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $subject->is_active ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Mapel Aktif</label>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($subject) ? 'Simpan Perubahan' : 'Tambah Mapel' }}
            </button>
        </div>
    </form>
</div>
@endsection
