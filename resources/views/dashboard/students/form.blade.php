@extends('layouts.dashboard')

@section('title', $student->exists ? 'Edit Siswa' : 'Tambah Siswa')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.students.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Data Siswa
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $student->exists ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $student->exists ? 'Perbarui data peserta didik.' : 'Isi formulir untuk mendaftarkan siswa baru.' }}</p>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
        <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            <span class="font-bold text-red-700 dark:text-red-400">Terdapat kesalahan:</span>
        </div>
        <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ $student->exists ? route('dashboard.students.update', $student->id) : route('dashboard.students.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($student->exists) @method('PUT') @endif

        {{-- Section: Data Akun --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Akun & Identitas</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama --}}
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $student->user->name ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $student->user->email ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ $student->exists ? 'Ganti Password' : 'Password' }}
                        @if(!$student->exists) <span class="text-red-500">*</span> @endif
                    </label>
                    <input type="password" name="password" id="password" {{ $student->exists ? '' : 'required' }}
                           placeholder="{{ $student->exists ? 'Kosongkan jika tidak diubah' : '' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- NISN --}}
                <div>
                    <label for="nisn" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NISN <span class="text-red-500">*</span></label>
                    <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $student->nisn ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all font-mono">
                </div>

                {{-- NIS --}}
                <div>
                    <label for="nis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIS <span class="text-red-500">*</span></label>
                    <input type="text" name="nis" id="nis" value="{{ old('nis', $student->nis ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all font-mono">
                </div>
            </div>
        </div>

        {{-- Section: Data Pribadi --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Pribadi</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Jenis Kelamin --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <div class="flex gap-4 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gender" value="L" {{ old('gender', $student->gender ?? '') === 'L' ? 'checked' : '' }} required
                                   class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gender" value="P" {{ old('gender', $student->gender ?? '') === 'P' ? 'checked' : '' }}
                                   class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Perempuan</span>
                        </label>
                    </div>
                </div>

                {{-- Tempat Lahir --}}
                <div>
                    <label for="birth_place" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tempat Lahir</label>
                    <input type="text" name="birth_place" id="birth_place" value="{{ old('birth_place', $student->birth_place ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d') ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Agama --}}
                <div>
                    <label for="religion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agama</label>
                    <select name="religion" id="religion" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">Pilih Agama</option>
                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $r)
                            <option value="{{ $r }}" {{ old('religion', $student->religion ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Golongan Darah --}}
                <div>
                    <label for="blood_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Golongan Darah</label>
                    <select name="blood_type" id="blood_type" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">Pilih</option>
                        @foreach(['A', 'B', 'AB', 'O'] as $bt)
                            <option value="{{ $bt }}" {{ old('blood_type', $student->blood_type ?? '') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Alamat --}}
                <div class="col-span-full">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat Lengkap</label>
                    <textarea name="address" id="address" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all resize-none">{{ old('address', $student->address ?? '') }}</textarea>
                </div>

                {{-- Foto --}}
                <div class="col-span-full" x-data="{ photoPreview: '{{ ($student->photo ?? '') ? asset('storage/' . $student->photo) : '' }}' }">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Siswa</label>
                    <div class="flex items-center gap-4">
                        <template x-if="photoPreview">
                            <div class="w-20 h-20 rounded-xl overflow-hidden border-2 border-primary-200 dark:border-primary-800">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </div>
                        </template>
                        <template x-if="!photoPreview">
                            <div class="w-20 h-20 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </template>
                        <input type="file" name="photo" id="photo" class="hidden" accept="image/*" 
                               @change="const file = $event.target.files[0]; if (file) { photoPreview = URL.createObjectURL(file) }">
                        <label for="photo" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm text-gray-700 dark:text-gray-300">
                            Pilih Foto
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Maksimal 2MB (JPG, PNG, WEBP)</p>
                </div>
            </div>
        </div>

        {{-- Section: Data Akademik --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Akademik</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Kelas --}}
                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas</label>
                    <select name="class_id" id="class_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">Belum Ditentukan</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id', $student->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tahun Masuk --}}
                <div>
                    <label for="entry_year" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Masuk <span class="text-red-500">*</span></label>
                    <input type="number" name="entry_year" id="entry_year" value="{{ old('entry_year', $student->entry_year ?? date('Y')) }}" required min="2000" max="2099"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="active" {{ old('status', $student->status ?? 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="graduated" {{ old('status', $student->status ?? '') === 'graduated' ? 'selected' : '' }}>Lulus</option>
                        <option value="transfer" {{ old('status', $student->status ?? '') === 'transfer' ? 'selected' : '' }}>Pindah</option>
                        <option value="dropout" {{ old('status', $student->status ?? '') === 'dropout' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Section: Data Orang Tua / Wali --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Orang Tua / Wali</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Nama Orang Tua --}}
                <div>
                    <label for="parent_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Orang Tua / Wali</label>
                    <input type="text" name="parent_name" id="parent_name" value="{{ old('parent_name', $student->parent_name ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- No. HP Orang Tua --}}
                <div>
                    <label for="parent_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No. HP Orang Tua</label>
                    <input type="text" name="parent_phone" id="parent_phone" value="{{ old('parent_phone', $student->parent_phone ?? '') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Email Orang Tua --}}
                <div>
                    <label for="parent_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Orang Tua</label>
                    <input type="email" name="parent_email" id="parent_email" value="{{ old('parent_email', $student->parent_email ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard.students.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium">
                Batal
            </a>
            <button type="submit" class="px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ $student->exists ? 'Simpan Perubahan' : 'Tambah Siswa' }}
            </button>
        </div>
    </form>
</div>
@endsection
