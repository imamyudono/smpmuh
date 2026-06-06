@extends('layouts.dashboard')

@section('title', 'Pengaturan Website')

@section('content')
<div x-data="{ tab: 'identitas' }" class="space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pengaturan Website</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola seluruh konten, identitas, dan tampilan halaman publik website sekolah.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl p-4 flex items-center gap-3">
        <svg class="w-5 h-5 text-green-600 dark:text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-green-800 dark:text-green-200 font-medium text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        
        {{-- Tabs Header --}}
        <div class="flex border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 overflow-x-auto custom-scrollbar">
            @php
                $tabs = [
                    'identitas' => ['label' => 'Identitas Sekolah', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    'hero' => ['label' => 'Hero & Banner', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    'konten' => ['label' => 'Konten Halaman', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    'kontak' => ['label' => 'Kontak & Sosmed', 'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
                ];
            @endphp
            @foreach($tabs as $key => $tabInfo)
            <button @click="tab = '{{ $key }}'" 
                    :class="tab === '{{ $key }}' ? 'border-primary-500 text-primary-600 dark:text-primary-400 bg-white dark:bg-gray-800' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-white/50 dark:hover:bg-gray-800/50'" 
                    class="px-5 py-4 border-b-2 font-semibold text-sm whitespace-nowrap transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tabInfo['icon'] }}"/></svg>
                {{ $tabInfo['label'] }}
            </button>
            @endforeach
        </div>

        <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            @csrf
            
            {{-- ═══ TAB 1: IDENTITAS SEKOLAH ═══ --}}
            <div x-show="tab === 'identitas'" x-transition.opacity class="space-y-8">
                
                {{-- Logo & Favicon --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Logo & Branding</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Logo dan favicon yang ditampilkan di navbar dan tab browser.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Logo Upload --}}
                        <div x-data="imageUploader('school_logo', '{{ isset($settings['school_logo']) && $settings['school_logo'] ? asset('storage/' . $settings['school_logo']) : '' }}')" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Logo Sekolah</label>
                            <div class="border-2 border-dashed rounded-xl p-4 text-center transition-colors"
                                 :class="isDragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-primary-400'"
                                 @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                                 @drop.prevent="isDragging = false; handleDrop($event)">
                                <template x-if="preview">
                                    <div class="relative inline-block">
                                        <img :src="preview" class="h-20 mx-auto object-contain rounded-lg shadow-sm">
                                        <button type="button" @click="removeImage()" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors shadow-lg">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-sm text-gray-500">Drag & drop atau <label for="school_logo" class="text-primary-600 font-semibold cursor-pointer hover:underline">pilih file</label></p>
                                        <p class="text-xs text-gray-400 mt-1">PNG, JPG, SVG, maks 5MB</p>
                                    </div>
                                </template>
                                <input type="file" name="school_logo" id="school_logo" class="hidden" accept="image/*" @change="handleFile($event)">
                            </div>
                            <input type="hidden" :name="'remove_school_logo'" :value="removed ? '1' : ''">
                        </div>

                        {{-- Favicon Upload --}}
                        <div x-data="imageUploader('school_favicon', '{{ isset($settings['school_favicon']) && $settings['school_favicon'] ? asset('storage/' . $settings['school_favicon']) : '' }}')" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Favicon</label>
                            <div class="border-2 border-dashed rounded-xl p-4 text-center transition-colors"
                                 :class="isDragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-primary-400'"
                                 @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                                 @drop.prevent="isDragging = false; handleDrop($event)">
                                <template x-if="preview">
                                    <div class="relative inline-block">
                                        <img :src="preview" class="h-16 mx-auto object-contain rounded-lg">
                                        <button type="button" @click="removeImage()" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors shadow-lg">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-sm text-gray-500">Drag & drop atau <label for="school_favicon" class="text-primary-600 font-semibold cursor-pointer hover:underline">pilih file</label></p>
                                        <p class="text-xs text-gray-400 mt-1">ICO, PNG, maks 1MB</p>
                                    </div>
                                </template>
                                <input type="file" name="school_favicon" id="school_favicon" class="hidden" accept="image/*" @change="handleFile($event)">
                            </div>
                            <input type="hidden" :name="'remove_school_favicon'" :value="removed ? '1' : ''">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                {{-- Identity Fields --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Informasi Umum</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Data identitas sekolah yang muncul di seluruh halaman website.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach([
                            ['school_name', 'Nama Sekolah', 'text'],
                            ['school_slogan', 'Slogan / Tagline', 'text'],
                            ['school_npsn', 'NPSN', 'text'],
                            ['principal_name', 'Nama Kepala Sekolah', 'text'],
                            ['founded_year', 'Tahun Berdiri', 'text'],
                        ] as [$key, $label, $type])
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        @endforeach
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Akreditasi</label>
                            <select name="accreditation" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                                <option value="A" {{ ($settings['accreditation'] ?? '') === 'A' ? 'selected' : '' }}>A (Unggul)</option>
                                <option value="B" {{ ($settings['accreditation'] ?? '') === 'B' ? 'selected' : '' }}>B (Baik)</option>
                                <option value="C" {{ ($settings['accreditation'] ?? '') === 'C' ? 'selected' : '' }}>C (Cukup)</option>
                                <option value="TT" {{ ($settings['accreditation'] ?? '') === 'TT' ? 'selected' : '' }}>Belum Terakreditasi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                {{-- Visi Misi --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Visi & Misi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Visi misi sekolah yang ditampilkan di halaman profil dan hero section.</p>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Visi Sekolah</label>
                            <textarea name="vision" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['vision'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Misi Sekolah <span class="text-gray-400 font-normal">(satu misi per baris)</span></label>
                            <textarea name="mission" rows="6" placeholder="Misi pertama...&#10;Misi kedua..." class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['mission'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                {{-- Sejarah --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Sejarah Sekolah</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Teks sejarah yang tampil di halaman Profil Sekolah.</p>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sejarah Singkat</label>
                            <textarea name="school_history" rows="6" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['school_history'] ?? '' }}</textarea>
                        </div>
                        {{-- Foto Kepala Sekolah --}}
                        <div x-data="imageUploader('principal_photo', '{{ isset($settings['principal_photo']) && $settings['principal_photo'] ? asset('storage/' . $settings['principal_photo']) : '' }}')" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto Kepala Sekolah</label>
                            <div class="border-2 border-dashed rounded-xl p-4 text-center transition-colors max-w-sm"
                                 :class="isDragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-primary-400'"
                                 @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                                 @drop.prevent="isDragging = false; handleDrop($event)">
                                <template x-if="preview">
                                    <div class="relative inline-block">
                                        <img :src="preview" class="h-24 mx-auto object-cover rounded-xl shadow-sm">
                                        <button type="button" @click="removeImage()" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors shadow-lg">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <p class="text-sm text-gray-500">Drag & drop atau <label for="principal_photo" class="text-primary-600 font-semibold cursor-pointer hover:underline">pilih file</label></p>
                                    </div>
                                </template>
                                <input type="file" name="principal_photo" id="principal_photo" class="hidden" accept="image/*" @change="handleFile($event)">
                            </div>
                            <input type="hidden" :name="'remove_principal_photo'" :value="removed ? '1' : ''">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB 2: HERO & BANNER ═══ --}}
            <div x-show="tab === 'hero'" style="display: none;" x-transition.opacity class="space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Hero Section (Banner Utama)</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Konten utama di bagian atas halaman beranda.</p>
                    
                    <div class="grid grid-cols-1 gap-6">
                        {{-- Badge --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Badge / Label Kecil</label>
                            <input type="text" name="hero_badge" value="{{ $settings['hero_badge'] ?? 'Pendaftaran PPDB Dibuka!' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="Contoh: Pendaftaran PPDB Dibuka!">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Baris 1</label>
                                <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? 'Bangun Masa Depan' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Baris 2 <span class="text-amber-500 font-normal">(teks berwarna kuning)</span></label>
                                <input type="text" name="hero_title_highlight" value="{{ $settings['hero_title_highlight'] ?? 'Gemilang Bersama Kami.' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi / Sub-judul</label>
                            <textarea name="hero_subtitle" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                        </div>

                        {{-- Hero Image --}}
                        <div x-data="imageUploader('hero_image', '{{ isset($settings['hero_image']) && $settings['hero_image'] ? asset('storage/' . $settings['hero_image']) : '' }}')" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Background Hero</label>
                            <div class="border-2 border-dashed rounded-xl p-6 text-center transition-colors"
                                 :class="isDragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-primary-400'"
                                 @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                                 @drop.prevent="isDragging = false; handleDrop($event)">
                                <template x-if="preview">
                                    <div class="relative inline-block">
                                        <img :src="preview" class="max-h-48 mx-auto object-cover rounded-xl shadow-lg">
                                        <button type="button" @click="removeImage()" class="absolute -top-2 -right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-sm hover:bg-red-600 transition-colors shadow-lg">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-sm text-gray-500">Drag & drop gambar atau <label for="hero_image" class="text-primary-600 font-semibold cursor-pointer hover:underline">pilih dari komputer</label></p>
                                        <p class="text-xs text-gray-400 mt-1">Rekomendasi: 1920×1080px, JPG/PNG/WebP, maks 5MB</p>
                                    </div>
                                </template>
                                <input type="file" name="hero_image" id="hero_image" class="hidden" accept="image/*" @change="handleFile($event)">
                            </div>
                            <input type="hidden" :name="'remove_hero_image'" :value="removed ? '1' : ''">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                {{-- CTA Buttons --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Tombol CTA (Call to Action)</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Tombol aksi di hero section dan section bawah halaman beranda.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Teks Tombol Utama</label>
                            <input type="text" name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? 'Daftar Sekarang' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Link Tombol Utama</label>
                            <input type="text" name="hero_cta_link" value="{{ $settings['hero_cta_link'] ?? '/ppdb' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="/ppdb">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Teks Tombol Sekunder</label>
                            <input type="text" name="hero_cta2_text" value="{{ $settings['hero_cta2_text'] ?? 'Kenali Kami' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Link Tombol Sekunder</label>
                            <input type="text" name="hero_cta2_link" value="{{ $settings['hero_cta2_link'] ?? '/profil' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="/profil">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                {{-- Bottom CTA Section --}}
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Section CTA Bawah</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Konten section ajakan di bawah halaman beranda.</p>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul CTA</label>
                            <input type="text" name="cta_title" value="{{ $settings['cta_title'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi CTA</label>
                            <textarea name="cta_subtitle" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['cta_subtitle'] ?? '' }}</textarea>
                        </div>
                        {{-- CTA Background Image --}}
                        <div x-data="imageUploader('cta_image', '{{ isset($settings['cta_image']) && $settings['cta_image'] ? asset('storage/' . $settings['cta_image']) : '' }}')" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Background CTA</label>
                            <div class="border-2 border-dashed rounded-xl p-4 text-center transition-colors"
                                 :class="isDragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-primary-400'"
                                 @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                                 @drop.prevent="isDragging = false; handleDrop($event)">
                                <template x-if="preview">
                                    <div class="relative inline-block">
                                        <img :src="preview" class="max-h-32 mx-auto object-cover rounded-xl shadow-sm">
                                        <button type="button" @click="removeImage()" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors shadow-lg">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-sm text-gray-500"><label for="cta_image" class="text-primary-600 font-semibold cursor-pointer hover:underline">Pilih file</label></p>
                                    </div>
                                </template>
                                <input type="file" name="cta_image" id="cta_image" class="hidden" accept="image/*" @change="handleFile($event)">
                            </div>
                            <input type="hidden" :name="'remove_cta_image'" :value="removed ? '1' : ''">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB 3: KONTEN HALAMAN ═══ --}}
            <div x-show="tab === 'konten'" style="display: none;" x-transition.opacity class="space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Judul Section Homepage</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Edit judul dan deskripsi section yang tampil di halaman beranda.</p>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Section Fasilitas</label>
                                <input type="text" name="facility_section_title" value="{{ $settings['facility_section_title'] ?? 'Lingkungan Belajar Terbaik.' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Section Berita</label>
                                <input type="text" name="news_section_title" value="{{ $settings['news_section_title'] ?? 'Tetap Terhubung dengan Kami.' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi Section Fasilitas</label>
                            <textarea name="facility_section_subtitle" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['facility_section_subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Google Maps</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Embed kode iframe Google Maps untuk ditampilkan di halaman kontak/profil.</p>
                    <textarea name="google_maps_embed" rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors font-mono text-sm" placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'>{{ $settings['google_maps_embed'] ?? '' }}</textarea>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-5">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <h4 class="text-sm font-bold text-blue-800 dark:text-blue-200 mb-1">Konten Lain</h4>
                            <p class="text-sm text-blue-700 dark:text-blue-300">Konten lainnya seperti <strong>Berita, Guru, Fasilitas, Prestasi, Galeri, Agenda, Ekstrakurikuler, dan Download</strong> sudah dapat dikelola melalui menu <strong>CMS</strong> di sidebar kiri. Setiap perubahan langsung tampil di halaman publik website.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB 4: KONTAK & SOSMED ═══ --}}
            <div x-show="tab === 'kontak'" style="display: none;" x-transition.opacity class="space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Informasi Kontak</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Data kontak yang ditampilkan di footer dan halaman profil.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Publik</label>
                            <input type="email" name="school_email" value="{{ $settings['school_email'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor Telepon</label>
                            <input type="text" name="school_phone" value="{{ $settings['school_phone'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Website Resmi</label>
                            <input type="text" name="school_website" value="{{ $settings['school_website'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor WhatsApp</label>
                            <input type="text" name="school_whatsapp" value="{{ $settings['school_whatsapp'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors" placeholder="6281234567890">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Lengkap</label>
                            <textarea name="school_address" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">{{ $settings['school_address'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700">

                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Media Sosial</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Link media sosial yang tampil di footer website. Kosongkan jika tidak dipakai.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach([
                            ['social_facebook', 'Facebook', 'https://facebook.com/...'],
                            ['social_instagram', 'Instagram', 'https://instagram.com/...'],
                            ['social_youtube', 'YouTube', 'https://youtube.com/@...'],
                            ['social_tiktok', 'TikTok', 'https://tiktok.com/@...'],
                            ['social_twitter', 'Twitter / X', 'https://x.com/...'],
                        ] as [$key, $label, $placeholder])
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ $label }} (URL)</label>
                            <input type="text" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}" placeholder="{{ $placeholder }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 transition-colors">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-gray-400">Perubahan akan langsung tampil di halaman publik setelah disimpan.</p>
                <button type="submit" class="btn btn-primary px-8 py-3 rounded-xl font-bold shadow-lg shadow-primary-500/30 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function imageUploader(fieldName, existingUrl) {
        return {
            preview: existingUrl || null,
            isDragging: false,
            removed: false,
            handleFile(event) {
                const file = event.target.files[0];
                if (file) {
                    this.preview = URL.createObjectURL(file);
                    this.removed = false;
                }
            },
            handleDrop(event) {
                const file = event.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    // Set the file to the hidden input
                    const input = this.$el.querySelector('input[type="file"]');
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                    this.preview = URL.createObjectURL(file);
                    this.removed = false;
                }
            },
            removeImage() {
                this.preview = null;
                this.removed = true;
                const input = this.$el.querySelector('input[type="file"]');
                if (input) input.value = '';
            }
        };
    }
</script>
@endpush
@endsection
