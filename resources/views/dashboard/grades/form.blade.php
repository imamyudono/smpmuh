@extends('layouts.dashboard')
@section('title', isset($grade) ? 'Edit Nilai' : 'Input Nilai')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.grades.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($grade) ? 'Edit Nilai Siswa' : 'Input Nilai Baru' }}</h1>
    </div>
    <form action="{{ isset($grade) ? route('dashboard.grades.update', $grade->id) : route('dashboard.grades.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($grade)) @method('PUT') @endif
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Siswa</label>
                    <select name="student_id" id="student_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="">Pilih Siswa...</option>
                        @foreach($students as $st)
                            <option value="{{ $st->id }}" {{ old('student_id', $grade->student_id ?? '') == $st->id ? 'selected' : '' }}>{{ $st->user->name ?? 'Unknown' }} ({{ $st->class->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="subject_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mata Pelajaran</label>
                    <select name="subject_id" id="subject_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="">Pilih Mapel...</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ old('subject_id', $grade->subject_id ?? '') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="semester_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Semester</label>
                    <select name="semester_id" id="semester_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ old('semester_id', $grade->semester_id ?? '') == $sem->id ? 'selected' : '' }}>{{ $sem->academicYear->name ?? '' }} — {{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Penilaian</label>
                    <select name="type" id="type" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="daily" {{ old('type', $grade->type ?? '') === 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="assignment" {{ old('type', $grade->type ?? '') === 'assignment' ? 'selected' : '' }}>Tugas</option>
                        <option value="midterm" {{ old('type', $grade->type ?? '') === 'midterm' ? 'selected' : '' }}>UTS / Tengah Semester</option>
                        <option value="final" {{ old('type', $grade->type ?? '') === 'final' ? 'selected' : '' }}>UAS / Akhir Semester</option>
                    </select>
                </div>
                <div class="col-span-1">
                    <label for="score" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nilai (0 - 100)</label>
                    <input type="number" name="score" id="score" value="{{ old('score', isset($grade) ? ($grade->score+0) : '') }}" step="0.01" min="0" max="100" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none font-bold text-lg" required>
                </div>
                <div class="col-span-full">
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none">{{ old('notes', $grade->notes ?? '') }}</textarea>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 font-bold">
                {{ isset($grade) ? 'Simpan Perubahan' : 'Simpan Nilai' }}
            </button>
        </div>
    </form>
</div>
@endsection
