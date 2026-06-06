@extends('layouts.dashboard')

@section('title', $teacher->exists ? 'Edit Guru & Staf' : 'Tambah Guru & Staf')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard.cms.teachers.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Data Guru
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">{{ $teacher->exists ? 'Edit Data Guru & Staf' : 'Tambah Guru Baru' }}</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $teacher->exists ? 'Perbarui data tenaga pendidik.' : 'Isi formulir untuk mendaftarkan pendidik atau staf baru.' }}</p>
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

    <form action="{{ $teacher->exists ? route('dashboard.cms.teachers.update', $teacher->id) : route('dashboard.cms.teachers.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($teacher->exists) @method('PUT') @endif

        {{-- Section: Data Akun --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Akun & Identitas Utama</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama --}}
                <div class="col-span-full">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $teacher->user->name ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $teacher->user->email ?? '') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ $teacher->exists ? 'Ganti Password' : 'Password' }}
                        @if(!$teacher->exists) <span class="text-red-500">*</span> @endif
                    </label>
                    <input type="password" name="password" id="password" {{ $teacher->exists ? '' : 'required' }}
                           placeholder="{{ $teacher->exists ? 'Kosongkan jika tidak diubah' : '' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- NIP --}}
                <div>
                    <label for="nip" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $teacher->nip ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all font-mono">
                </div>

                {{-- NUPTK --}}
                <div>
                    <label for="nuptk" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NUPTK</label>
                    <input type="text" name="nuptk" id="nuptk" value="{{ old('nuptk', $teacher->nuptk ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all font-mono">
                </div>
            </div>
        </div>

        {{-- Section: Data Kepegawaian & Akademik --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Data Kepegawaian & Akademik</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Status --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Kepegawaian <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="honorer" {{ old('status', $teacher->status ?? '') === 'honorer' ? 'selected' : '' }}>Honorer</option>
                        <option value="kontrak" {{ old('status', $teacher->status ?? '') === 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                        <option value="PNS" {{ old('status', $teacher->status ?? '') === 'PNS' ? 'selected' : '' }}>PNS</option>
                    </select>
                </div>

                {{-- Pendidikan --}}
                <div>
                    <label for="education_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                    <select name="education_level" id="education_level" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="S1" {{ old('education_level', $teacher->education_level ?? 'S1') === 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                        <option value="S2" {{ old('education_level', $teacher->education_level ?? '') === 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                        <option value="S3" {{ old('education_level', $teacher->education_level ?? '') === 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                    </select>
                </div>

                {{-- Spesialisasi --}}
                <div class="col-span-full md:col-span-1">
                    <label for="subject_specialty" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mata Pelajaran / Spesialisasi</label>
                    <input type="text" name="subject_specialty" id="subject_specialty" value="{{ old('subject_specialty', $teacher->subject_specialty ?? '') }}"
                           placeholder="Contoh: Matematika, Guru Kelas"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Tanggal Bergabung --}}
                <div>
                    <label for="join_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Bergabung</label>
                    <input type="date" name="join_date" id="join_date" value="{{ old('join_date', $teacher->join_date?->format('Y-m-d') ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Status Aktif (Toggle) --}}
                <div class="col-span-full mt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" name="is_active" value="1" class="sr-only" {{ old('is_active', $teacher->is_active ?? true) ? 'checked' : '' }}>
                            <div class="block w-14 h-8 bg-gray-200 dark:bg-gray-700 rounded-full transition-colors peer-checked:bg-primary-600"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition-transform peer-checked:translate-x-6"></div>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-gray-900 dark:text-white">Status Aktif Mengajar</span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400">Guru ditampilkan di sistem akademik</span>
                        </div>
                    </label>
                    <style>.sr-only:checked ~ .block { background-color: #0d9488; } .sr-only:checked ~ .dot { transform: translateX(1.5rem); }</style>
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
                            <input type="radio" name="gender" value="L" {{ old('gender', $teacher->gender ?? '') === 'L' ? 'checked' : '' }} required
                                   class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gender" value="P" {{ old('gender', $teacher->gender ?? '') === 'P' ? 'checked' : '' }}
                                   class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Perempuan</span>
                        </label>
                    </div>
                </div>

                {{-- Tempat Lahir --}}
                <div>
                    <label for="birth_place" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tempat Lahir</label>
                    <input type="text" name="birth_place" id="birth_place" value="{{ old('birth_place', $teacher->birth_place ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', $teacher->birth_date?->format('Y-m-d') ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Agama --}}
                <div>
                    <label for="religion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agama</label>
                    <select name="religion" id="religion" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                        <option value="">Pilih Agama</option>
                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $r)
                            <option value="{{ $r }}" {{ old('religion', $teacher->religion ?? '') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Nomor Telepon/WA --}}
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No. HP / WA</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $teacher->phone ?? '') }}" placeholder="08xxxxxxxx"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                </div>

                {{-- Alamat --}}
                <div class="col-span-full">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat Lengkap</label>
                    <textarea name="address" id="address" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-all resize-none">{{ old('address', $teacher->address ?? '') }}</textarea>
                </div>

                {{-- Foto --}}
                <div class="col-span-full" x-data="{ photoPreview: '{{ ($teacher->photo ?? '') ? asset('storage/' . $teacher->photo) : '' }}' }">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Profil Kepegawaian</label>
                    <div class="flex items-center gap-4">
                        <template x-if="photoPreview">
                            <div class="w-20 h-20 rounded-xl overflow-hidden border-2 border-primary-200 dark:border-primary-800">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </div>
                        </template>
                        <template x-if="!photoPreview">
                            <div class="w-20 h-20 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        </template>
                        <input type="file" name="photo" id="photo" class="hidden" accept="image/*" 
                               @change="const file = $event.target.files[0]; if (file) { photoPreview = URL.createObjectURL(file) }">
                        <label for="photo" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-sm text-gray-700 dark:text-gray-300">
                            Pilih Foto
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Format pas foto resmi (Maks 2MB, JPG/PNG)</p>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard.cms.teachers.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium">
                Batal
            </a>
            <button type="submit" class="px-8 py-2.5 rounded-xl text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all font-bold">
                {{ $teacher->exists ? 'Simpan Perubahan' : 'Tambah Guru & Staf' }}
            </button>
        </div>
    </form>
</div>
@endsection
