@extends('layouts.dashboard')

@section('title', 'Tulis Berita')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('dashboard.cms.posts.index') }}" class="p-2 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ isset($post->id) ? 'Edit Berita' : 'Tulis Berita Baru' }}</h1>
    </div>

    <form action="{{ isset($post->id) ? route('dashboard.cms.posts.update', $post->id) : route('dashboard.cms.posts.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 md:p-8 space-y-6">
        @csrf
        @if(isset($post->id)) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Berita</label>
            <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="Masukkan judul berita yang menarik...">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Publikasi</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                    <option value="published" {{ old('status', $post->status ?? '') == 'published' ? 'selected' : '' }}>Publikasi Sangsung</option>
                    <option value="draft" {{ old('status', $post->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Simpan sebagai Draft</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar Utama (Thumbnail)</label>
            @if(isset($post->featured_image))
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="Preview" class="h-32 rounded-xl object-cover">
                </div>
            @endif
            <input type="file" name="featured_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 dark:file:bg-gray-700 dark:file:text-gray-300">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konten / Isi Berita</label>
            <textarea name="content" rows="10" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ old('content', $post->content ?? '') }}</textarea>
            <p class="mt-2 text-xs text-gray-500">Mendukung format paragraf dasar.</p>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_pinned" id="is_pinned" value="1" {{ old('is_pinned', $post->is_pinned ?? false) ? 'checked' : '' }} class="w-4 h-4 text-primary-600 rounded border-gray-300 focus:ring-primary-500">
            <label for="is_pinned" class="text-sm text-gray-700 dark:text-gray-300">Sematkan berita ini di posisi atas</label>
        </div>

        <div class="pt-4 flex justify-end gap-4 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('dashboard.cms.posts.index') }}" class="btn px-6 py-2.5 rounded-xl font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 transition-colors">Batal</a>
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-primary-500/30">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
