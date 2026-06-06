@extends('layouts.dashboard')

@section('title', isset($achievement) ? 'Edit Prestasi' : 'Tambah Prestasi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.achievements.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Prestasi
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($achievement) ? 'Edit Prestasi' : 'Tambah Prestasi Baru' }}</h1>
    </div>

    <form action="{{ isset($achievement) ? route('dashboard.cms.achievements.update', $achievement->id) : route('dashboard.cms.achievements.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($achievement))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Prestasi --}}
                <div class="col-span-full">
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul / Nama Prestasi</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $achievement->title ?? '') }}" 
                           placeholder="Misal: Juara 1 Lomba OSN Matematika Tingkat Nasional"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" 
                              placeholder="Ceritakan detail prestasi yang diraih..."
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $achievement->description ?? '') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tingkat --}}
                <div>
                    <label for="level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tingkat</label>
                    <select name="level" id="level" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="school" {{ old('level', $achievement->level ?? '') === 'school' ? 'selected' : '' }}>Sekolah</option>
                        <option value="city" {{ old('level', $achievement->level ?? '') === 'city' ? 'selected' : '' }}>Kabupaten/Kota</option>
                        <option value="province" {{ old('level', $achievement->level ?? '') === 'province' ? 'selected' : '' }}>Provinsi</option>
                        <option value="national" {{ old('level', $achievement->level ?? '') === 'national' ? 'selected' : '' }}>Nasional</option>
                        <option value="international" {{ old('level', $achievement->level ?? '') === 'international' ? 'selected' : '' }}>Internasional</option>
                    </select>
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select name="category" id="category" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                        <option value="academic" {{ old('category', $achievement->category ?? '') === 'academic' ? 'selected' : '' }}>Akademik</option>
                        <option value="non-academic" {{ old('category', $achievement->category ?? '') === 'non-academic' ? 'selected' : '' }}>Non-Akademik</option>
                    </select>
                </div>

                {{-- Tanggal --}}
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Perolehan</label>
                    <input type="date" name="date" id="date" value="{{ old('date', isset($achievement) ? \Carbon\Carbon::parse($achievement->date)->format('Y-m-d') : '') }}" 
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                </div>

                {{-- Peserta / Peraih --}}
                <div>
                    <label for="participants" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Peraih (Pisahkan koma)</label>
                    <input type="text" name="participants" id="participants" value="{{ old('participants', isset($achievement) && is_array($achievement->participants) ? implode(', ', $achievement->participants) : '') }}" 
                           placeholder="Misal: Ahmad, Budi, Siti"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Foto Dokumentasi --}}
                <div class="col-span-full" x-data="{ photoPreview: '{{ $achievement->image ?? '' ? asset('storage/' . $achievement->image) : '' }}' }">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Dokumentasi / Sertifikat</label>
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
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn btn-primary px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ isset($achievement) ? 'Simpan Perubahan' : 'Tambah Prestasi' }}
            </button>
        </div>
    </form>
</div>
@endsection
