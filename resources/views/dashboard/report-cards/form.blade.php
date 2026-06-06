@extends('layouts.dashboard')
@section('title', isset($reportCard) ? 'Edit Rapor' : 'Buat Rapor')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.report-cards.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($reportCard) ? 'Edit E-Rapor' : 'Buat Rapor Baru' }}</h1>
    </div>
    <form action="{{ isset($reportCard) ? route('dashboard.report-cards.update', $reportCard->id) : route('dashboard.report-cards.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($reportCard)) @method('PUT') @endif
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Siswa</label>
                    <select name="student_id" id="student_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="">Pilih Siswa...</option>
                        @foreach($students as $st)
                            <option value="{{ $st->id }}" {{ old('student_id', $reportCard->student_id ?? '') == $st->id ? 'selected' : '' }}>{{ $st->user->name ?? 'Unknown' }} ({{ $st->class->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas Target</label>
                    <select name="class_id" id="class_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="">Pilih Kelas...</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ old('class_id', $reportCard->class_id ?? '') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="semester_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Semester</label>
                    <select name="semester_id" id="semester_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="">Pilih Semester...</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ old('semester_id', $reportCard->semester_id ?? '') == $sem->id ? 'selected' : '' }}>{{ $sem->academicYear->name ?? '' }} — {{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Publikasi</label>
                    <select name="status" id="status" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none" required>
                        <option value="draft" {{ old('status', $reportCard->status ?? '') === 'draft' ? 'selected' : '' }}>Draf (Disembunyikan)</option>
                        <option value="published" {{ old('status', $reportCard->status ?? '') === 'published' ? 'selected' : '' }}>Terbit (Bisa diakses siswa)</option>
                    </select>
                </div>
                <div>
                    <label for="total_score" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Total Nilai (Opsional)</label>
                    <input type="number" name="total_score" id="total_score" value="{{ old('total_score', isset($reportCard) && $reportCard->total_score ? ($reportCard->total_score+0) : '') }}" step="0.01" min="0" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none font-bold text-lg">
                </div>
                <div>
                    <label for="rank" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Peringkat Kelas (Opsional)</label>
                    <input type="number" name="rank" id="rank" value="{{ old('rank', $reportCard->rank ?? '') }}" min="1" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none font-bold text-lg text-amber-600 dark:text-amber-500">
                </div>
                <div class="col-span-full">
                    <label for="teacher_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Wali Kelas (Opsional)</label>
                    <textarea name="teacher_notes" id="teacher_notes" rows="3" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none">{{ old('teacher_notes', $reportCard->teacher_notes ?? '') }}</textarea>
                </div>
                <div class="col-span-full">
                    <label for="principal_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Kepala Sekolah (Opsional)</label>
                    <textarea name="principal_notes" id="principal_notes" rows="3" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none">{{ old('principal_notes', $reportCard->principal_notes ?? '') }}</textarea>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 font-bold">
                {{ isset($reportCard) ? 'Simpan Perubahan' : 'Buat Rapor' }}
            </button>
        </div>
    </form>
</div>
@endsection
