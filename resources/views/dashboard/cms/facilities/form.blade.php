@extends('layouts.dashboard')

@section('title', isset($facility) ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.facilities.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Fasilitas
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($facility) ? 'Edit Fasilitas' : 'Tambah Fasilitas Baru' }}</h1>
    </div>

    <form action="{{ isset($facility) ? route('dashboard.cms.facilities.update', $facility->id) : route('dashboard.cms.facilities.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($facility))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Fasilitas --}}
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $facility->name ?? '') }}" 
                           placeholder="Misal: Laboratorium Komputer, Lapangan Basket"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" 
                              placeholder="Jelaskan detail fasilitas, kapasitas, atau kegunaannya..."
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $facility->description ?? '') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="category" id="category" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="lab" {{ old('category', $facility->category ?? '') === 'lab' ? 'selected' : '' }}>Laboratorium</option>
                        <option value="library" {{ old('category', $facility->category ?? '') === 'library' ? 'selected' : '' }}>Perpustakaan</option>
                        <option value="sport" {{ old('category', $facility->category ?? '') === 'sport' ? 'selected' : '' }}>Olahraga</option>
                        <option value="class" {{ old('category', $facility->category ?? '') === 'class' ? 'selected' : '' }}>Ruang Kelas</option>
                        <option value="other" {{ old('category', $facility->category ?? '') === 'other' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Kondisi --}}
                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kondisi</label>
                    <select name="condition" id="condition" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="good" {{ old('condition', $facility->condition ?? 'good') === 'good' ? 'selected' : '' }}>Baik</option>
                        <option value="fair" {{ old('condition', $facility->condition ?? '') === 'fair' ? 'selected' : '' }}>Cukup</option>
                        <option value="poor" {{ old('condition', $facility->condition ?? '') === 'poor' ? 'selected' : '' }}>Rusak</option>
                    </select>
                    @error('condition') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Kapasitas --}}
                <div>
                    <label for="capacity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kapasitas (Opsional)</label>
                    <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $facility->capacity ?? '') }}" 
                           placeholder="Misal: 40"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                    @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Foto Fasilitas --}}
                <div class="col-span-full" x-data="{ photoPreview: '{{ isset($facility) && $facility->images ? asset('storage/' . json_decode($facility->images, true)[0] ?? '') : '' }}' }">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto / Gambar Fasilitas</label>
                    <div class="flex items-center gap-4">
                        <template x-if="photoPreview">
                            <div class="w-40 h-24 rounded-xl overflow-hidden border-2 border-primary-100">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </div>
                        </template>
                        <template x-if="!photoPreview">
                            <div class="w-40 h-24 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </template>
                        <input type="file" name="image" id="image" class="hidden" accept="image/*" 
                               @change="const file = $event.target.files[0]; if (file) { photoPreview = URL.createObjectURL(file) }">
                        <label for="image" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm">
                            Pilih Gambar
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Maksimal 2MB (JPG, PNG, WEBP)</p>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($facility) ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}
            </button>
        </div>
    </form>
</div>
@endsection
