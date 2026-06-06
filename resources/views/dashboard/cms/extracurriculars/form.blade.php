@extends('layouts.dashboard')

@section('title', isset($extracurricular) ? 'Edit Ekskul' : 'Tambah Ekskul')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.extracurriculars.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Ekskul
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ isset($extracurricular) ? 'Edit Data Ekskul' : 'Tambah Ekskul Baru' }}</h1>
    </div>

    <form action="{{ isset($extracurricular) ? route('dashboard.cms.extracurriculars.update', $extracurricular->id) : route('dashboard.cms.extracurriculars.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($extracurricular))
            @method('PUT')
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Ekskul --}}
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Ekstrakurikuler</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $extracurricular->name ?? '') }}" 
                           placeholder="Misal: Pramuka, Basket, KIR, Jurnalistik"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi / Visi Misi</label>
                    <textarea name="description" id="description" rows="3" 
                              placeholder="Jelaskan detail kegiatan ekskul..."
                              class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">{{ old('description', $extracurricular->description ?? '') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Pembina --}}
                <div>
                    <label for="advisor_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Guru Pembina</label>
                    <select name="advisor_id" id="advisor_id" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">Pilih Guru Pembina</option>
                        @if(isset($teachers))
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->user_id }}" {{ old('advisor_id', $extracurricular->advisor_id ?? '') == $teacher->user_id ? 'selected' : '' }}>
                                {{ $teacher->user->name ?? $teacher->name ?? '-' }}
                            </option>
                        @endforeach
                        @endif
                    </select>
                </div>

                {{-- Jadwal --}}
                <div>
                    <label for="schedule" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jadwal Latihan</label>
                    <input type="text" name="schedule" id="schedule" value="{{ old('schedule', $extracurricular->schedule ?? '') }}" 
                           placeholder="Misal: Sabtu, 14:00 - 16:00"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Kapasitas Maksimal --}}
                <div>
                    <label for="max_members" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Maksimal Anggota</label>
                    <input type="number" name="max_members" id="max_members" value="{{ old('max_members', $extracurricular->max_members ?? '') }}" 
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Status Aktif --}}
                <div class="flex items-center gap-2 mt-8">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $extracurricular->is_active ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Ekstrakurikuler Aktif</label>
                </div>

                {{-- Foto / Logo Ekskul --}}
                <div class="col-span-full" x-data="{ photoPreview: '{{ $extracurricular->image ?? '' ? asset('storage/' . $extracurricular->image) : '' }}' }">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto / Logo Ekskul</label>
                    <div class="flex items-center gap-4">
                        <template x-if="photoPreview">
                            <div class="w-24 h-24 rounded-xl overflow-hidden border-2 border-primary-100">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </div>
                        </template>
                        <template x-if="!photoPreview">
                            <div class="w-24 h-24 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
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
                {{ isset($extracurricular) ? 'Simpan Ekskul' : 'Tambah Ekskul' }}
            </button>
        </div>
    </form>
</div>
@endsection
