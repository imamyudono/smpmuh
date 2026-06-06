@extends('layouts.dashboard')
@section('title', isset($class) ? 'Edit Kelas' : 'Tambah Kelas')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.academic.classes.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($class) ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h1>
    </div>
    <form action="{{ isset($class) ? route('dashboard.academic.classes.update', $class->id) : route('dashboard.academic.classes.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($class)) @method('PUT') @endif
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kelas</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $class->name ?? '') }}" placeholder="Contoh: VII-A"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="grade_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tingkat</label>
                    <select name="grade_level" id="grade_level" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="VII" {{ old('grade_level', $class->grade_level ?? '') === 'VII' ? 'selected' : '' }}>VII</option>
                        <option value="VIII" {{ old('grade_level', $class->grade_level ?? '') === 'VIII' ? 'selected' : '' }}>VIII</option>
                        <option value="IX" {{ old('grade_level', $class->grade_level ?? '') === 'IX' ? 'selected' : '' }}>IX</option>
                    </select>
                </div>
                <div>
                    <label for="academic_year_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Ajaran</label>
                    <select name="academic_year_id" id="academic_year_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        @foreach($years as $yr)
                            <option value="{{ $yr->id }}" {{ old('academic_year_id', $class->academic_year_id ?? '') == $yr->id ? 'selected' : '' }}>{{ $yr->name }} {{ $yr->is_active ? '(Aktif)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="homeroom_teacher_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Wali Kelas</label>
                    <select name="homeroom_teacher_id" id="homeroom_teacher_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($teachers as $tc)
                            <option value="{{ $tc->id }}" {{ old('homeroom_teacher_id', $class->homeroom_teacher_id ?? '') == $tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="capacity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kapasitas</label>
                    <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $class->capacity ?? 30) }}" min="1" max="50"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($class) ? 'Simpan Perubahan' : 'Tambah Kelas' }}
            </button>
        </div>
    </form>
</div>
@endsection
