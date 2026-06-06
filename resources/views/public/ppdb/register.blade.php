@extends('layouts.public')

@section('title', 'Form Pendaftaran PPDB')

@section('content')

<section class="min-h-screen bg-gray-50 dark:bg-navy-light pt-24 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Form Pendafataran PPDB</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Isi data dengan lengkap dan benar sesuai dokumen resmi.</p>
        </div>

        <div class="card overflow-hidden" x-data="{ step: 1, maxStep: 3 }">
            
            {{-- Stepper Header --}}
            <div class="bg-gray-100 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-700 px-6 py-4">
                <div class="flex items-center justify-between relative">
                    <div class="absolute left-0 top-1/2 -mt-px w-full h-0.5 bg-gray-200 dark:bg-gray-700 z-0"></div>
                    <div class="absolute left-0 top-1/2 -mt-px h-0.5 bg-primary-600 z-0 transition-all duration-300" :style="'width: ' + ((step - 1) / (maxStep - 1) * 100) + '%'"></div>
                    
                    @foreach(['Data Pribadi', 'Data Orang Tua', 'Unggah Berkas'] as $index => $label)
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                                 :class="step >= {{ $index + 1 }} ? 'bg-primary-600 text-white ring-4 ring-primary-100 dark:ring-primary-900/30' : 'bg-white dark:bg-gray-800 text-gray-400 border-2 border-gray-200 dark:border-gray-600'">
                                {{ $index + 1 }}
                            </div>
                            <span class="mt-2 text-xs font-medium hidden sm:block" :class="step >= {{ $index + 1 }} ? 'text-primary-600 dark:text-primary-400' : 'text-gray-500'">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 md:p-8">
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- STEP 1: Data Pribadi --}}
                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Informasi Calon Siswa</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap (Sesuai Ijazah/Akte)</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NISN</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" placeholder="10 Digit angka" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIK (Nomor Induk Kependudukan)</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tempat Lahir</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Lahir</label>
                                <input type="date" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Kelamin</label>
                                <select class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agama</label>
                                <select class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                    <option value="">Pilih...</option>
                                    <option value="islam">Islam</option>
                                    <option value="kristen">Kristen</option>
                                    <option value="katolik">Katolik</option>
                                    <option value="hindu">Hindu</option>
                                    <option value="buddha">Buddha</option>
                                    <option value="konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Asal Sekolah Dasar (SD/MI)</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 2: Data Orang Tua --}}
                    <div x-show="step === 2" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Informasi Orang Tua / Wali</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2 border-b border-gray-200 dark:border-gray-700 pb-2">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200">Data Ayah</h4>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Ayah</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pekerjaan Ayah</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>

                            <div class="col-span-1 md:col-span-2 border-b border-gray-200 dark:border-gray-700 pb-2 mt-4">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200">Data Ibu</h4>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Ibu</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pekerjaan Ibu</label>
                                <input type="text" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>

                            <div class="col-span-1 md:col-span-2 border-b border-gray-200 dark:border-gray-700 pb-2 mt-4">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200">Kontak yang dapat dihubungi</h4>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No. WhatsApp / HP</label>
                                <input type="tel" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email (opsional)</label>
                                <input type="email" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat Tempat Tinggal</label>
                                <textarea rows="3" class="w-full rounded-xl border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 3: Upload Berkas --}}
                    <div x-show="step === 3" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Unggah Dokumen Pendukung</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Pastikan file yang diunggah berbentuk JPG/PNG/PDF dan jelas terbaca (Max 2MB per file).</p>
                        
                        <div class="space-y-6">
                            {{-- Field Upload --}}
                            @foreach([
                                'kk' => 'Kartu Keluarga (KK)', 
                                'akte' => 'Akta Kelahiran', 
                                'foto' => 'Pas Foto 3x4 (Latar Merah)',
                                'skl' => 'Surat Keterangan Lulus / Ijazah (Opsional)'
                            ] as $key => $label)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ $label }} {!! $key == 'skl' ? '' : '<span class="text-red-500">*</span>' !!}</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl relative hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                            <label for="file-{{ $key }}" class="relative cursor-pointer bg-transparent rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                                <span>Upload a file</span>
                                                <input id="file-{{ $key }}" name="{{ $key }}" type="file" class="sr-only" {{ $key == 'skl' ? '' : 'required' }}>
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-500">PNG, JPG, PDF up to 2MB</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="agreement" name="agreement" type="checkbox" required class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="agreement" class="font-medium text-gray-700 dark:text-gray-300">Pernyataan Kebenaran Data</label>
                                    <p class="text-gray-500">Saya menyatakan bahwa data dan dokumen yang saya berikan adalah benar dan valid sesuai dengan aslinya.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-between">
                        <button type="button" x-show="step > 1" @click="step--" class="btn btn-secondary text-sm">Kembali</button>
                        <div x-show="step === 1"></div> {{-- Spacer --}}
                        
                        <button type="button" x-show="step < maxStep" @click="step++" class="btn btn-primary text-sm">Selanjutnya</button>
                        <button type="button" x-show="step === maxStep" class="btn btn-success text-sm bg-green-600 hover:bg-green-700 text-white shadow-lg shadow-green-600/30 font-bold px-6 border-0">Kirim Pendaftaran</button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</section>

@endsection
