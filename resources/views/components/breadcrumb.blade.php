{{-- Breadcrumb --}}
@props(['items' => [], 'inverse' => false])

@php
    $baseText = $inverse ? 'text-white/80 hover:text-white' : 'text-gray-500 dark:text-gray-400 hover:text-primary-600';
    $activeText = $inverse ? 'text-white' : 'text-gray-900 dark:text-gray-200';
    $separator = $inverse ? 'text-white/50' : 'text-gray-300 dark:text-gray-600';
@endphp

<nav class="flex items-center gap-2 text-sm">
    <a href="/dashboard" class="{{ $baseText }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    </a>
    @foreach($items ?? [] as $item)
        <svg class="w-3.5 h-3.5 {{ $separator }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        @if(isset($item['url']))
            <a href="{{ $item['url'] }}" class="{{ $baseText }}">{{ $item['label'] }}</a>
        @else
            <span class="{{ $activeText }} font-medium">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
