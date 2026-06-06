@extends('layouts.dashboard')

@section('title', isset($download) ? 'Edit Berkas' : 'Unggah Berkas')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.downloads.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Pusat Unduhan
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($download) ? 'Edit Berkas Unduhan' : 'Unggah Berkas Baru' }}</h1>
    </div>

    <form action="{{ isset($download) ? route('dashboard.cms.downloads.update', $download->id) : route('dashboard.cms.downloads.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($download))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Berkas --}}
                <div class="col-span-full">
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama / Judul Berkas</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $download->title ?? '') }}" 
                           placeholder="Misal: Brosur PPDB 2026/2027"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan (Opsional)</label>
                    <textarea name="description" id="description" rows="2" 
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $download->description ?? '') }}</textarea>
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="category" id="category" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="document" {{ old('category', $download->category ?? 'document') === 'document' ? 'selected' : '' }}>Dokumen</option>
                        <option value="form" {{ old('category', $download->category ?? '') === 'form' ? 'selected' : '' }}>Formulir</option>
                        <option value="report" {{ old('category', $download->category ?? '') === 'report' ? 'selected' : '' }}>Laporan</option>
                        <option value="other" {{ old('category', $download->category ?? '') === 'other' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                {{-- Status Publik --}}
                <div class="flex items-center gap-2 mt-8">
                    <input type="checkbox" name="is_public" id="is_public" value="1" 
                           {{ old('is_public', $download->is_public ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_public" class="text-sm font-medium text-gray-700 dark:text-gray-300">Tampilkan di Website Publik</label>
                </div>

                {{-- Upload File --}}
                <div class="col-span-full">
                    <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pilih Berkas</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl dark:border-gray-700 dark:bg-gray-900">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                <label for="file" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500 px-2 transition-colors">
                                    <span>Unggah berkas</span>
                                    <input id="file" name="file" type="file" class="sr-only" {{ isset($download) ? '' : 'required' }}>
                                </label>
                                <p class="pl-1">atau seret dan lepas</p>
                            </div>
                            <p class="text-xs text-gray-500">PDF, DOCX, XLSX, ZIP hingga 10MB</p>
                        </div>
                    </div>
                    @if(isset($download))
                        <div class="mt-2 p-2 bg-gray-50 dark:bg-gray-900/50 rounded-lg flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            Berkas saat ini: <span class="font-bold truncate">{{ basename($download->file_path) }}</span>
                        </div>
                    @endif
                    @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($download) ? 'Simpan Perubahan' : 'Unggah Berkas' }}
            </button>
        </div>
    </form>
</div>
@endsection
