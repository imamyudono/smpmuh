@extends('layouts.dashboard')

@section('title', isset($gallery) ? 'Edit Album' : 'Buat Album')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.galleries.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Galeri
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($gallery) ? 'Edit Album Galeri' : 'Buat Album Galeri Baru' }}</h1>
    </div>

    <form action="{{ isset($gallery) ? route('dashboard.cms.galleries.update', $gallery->id) : route('dashboard.cms.galleries.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($gallery))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Album --}}
                <div class="col-span-full">
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama / Judul Album</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $gallery->title ?? '') }}" 
                           placeholder="Misal: Dokumentasi Kelulusan Siswa Angkatan 2026"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan Album (Opsional)</label>
                    <textarea name="description" id="description" rows="3" 
                              placeholder="Detail singkat tentang album ini..."
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $gallery->description ?? '') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="category" id="category" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="Kegiatan" {{ old('category', $gallery->category ?? '') === 'Kegiatan' ? 'selected' : '' }}>Kegiatan Siswa</option>
                        <option value="Fasilitas" {{ old('category', $gallery->category ?? '') === 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="Prestasi" {{ old('category', $gallery->category ?? '') === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="Lainnya" {{ old('category', $gallery->category ?? '') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                {{-- Tanggal Kejadian --}}
                <div>
                    <label for="event_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Kegiatan</label>
                    <input type="date" name="event_date" id="event_date" 
                           value="{{ old('event_date', isset($gallery) && $gallery->event_date ? \Carbon\Carbon::parse($gallery->event_date)->format('Y-m-d') : '') }}" 
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Status Publikasi --}}
                <div class="flex items-center gap-2 mt-8">
                    <input type="checkbox" name="is_published" id="is_published" value="1" 
                           {{ old('is_published', $gallery->is_published ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_published" class="text-sm font-medium text-gray-700 dark:text-gray-300">Terbitkan Album</label>
                </div>

                {{-- Upload Banyak Foto --}}
                <div class="col-span-full">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unggah Foto (Bisa pilih banyak sekaligus)</label>
                    <div class="flex items-center justify-center w-full">
                        <label for="images" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                </svg>
                                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Klik untuk unggah</span> atau seret dan lepas</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG atau WEBP (Maks. 5MB per foto)</p>
                            </div>
                            <input id="images" name="images[]" type="file" class="hidden" multiple accept="image/*" />
                        </label>
                    </div>
                </div>

                {{-- Review Foto yang Sudah Ada --}}
                @if(isset($gallery) && $gallery->images->count() > 0)
                <div class="col-span-full">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Foto Saat Ini ({{ $gallery->images->count() }})</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                        @foreach($gallery->images as $image)
                        <div class="relative group aspect-square rounded-lg overflow-hidden border border-gray-100 dark:border-gray-700">
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <form action="{{ route('dashboard.cms.galleries.images.destroy', $image->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-red-600 rounded-full text-white hover:bg-red-700 transition" title="Hapus Foto">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($gallery) ? 'Simpan Album' : 'Buat Album' }}
            </button>
        </div>
    </form>
</div>
@endsection
