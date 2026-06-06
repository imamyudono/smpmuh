@extends('layouts.dashboard')

@section('title', 'Manajemen Galeri')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Galeri Foto & Album</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola album dokumentasi kegiatan sekolah.</p>
        </div>
        <a href="{{ route('dashboard.cms.galleries.create') }}" class="btn btn-primary px-4 py-2 rounded-xl flex items-center gap-2 text-white bg-primary-600 hover:bg-primary-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Album Baru
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden group">
            <div class="aspect-video relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                @if($gallery->images->count() > 0)
                    <img src="{{ asset('storage/' . $gallery->images->first()->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                    <div class="flex gap-2">
                        <a href="{{ route('dashboard.cms.galleries.edit', $gallery->id) }}" class="p-2 bg-white/20 backdrop-blur-md rounded-lg text-white hover:bg-white/40 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l-3 3V21h7l3-3M16.5 3.5a2.121 2.121 0 113 3L7 19H4v-3L16.5 3.5z"/></svg>
                        </a>
                        <form action="{{ route('dashboard.cms.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus album ini beserta semua fotonya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-red-500/20 backdrop-blur-md rounded-lg text-red-200 hover:bg-red-500/40 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="absolute top-3 right-3 px-2 py-1 rounded-md bg-white/80 dark:bg-gray-900/80 backdrop-blur text-[10px] font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 shadow-sm">
                    {{ $gallery->category }}
                </div>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-gray-900 dark:text-white line-clamp-1 truncate">{{ $gallery->title }}</h3>
                <div class="flex justify-between items-center mt-3 text-xs text-gray-500 dark:text-gray-400">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $gallery->images->count() }} Foto
                    </span>
                    <span>{{ $gallery->event_date ? \Carbon\Carbon::parse($gallery->event_date)->format('d M Y') : $gallery->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-gray-500 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700">
            Album galeri belum tersedia.
        </div>
        @endforelse
    </div>

    @if($galleries->hasPages())
    <div class="mt-8">
        {{ $galleries->links() }}
    </div>
    @endif
</div>
@endsection
