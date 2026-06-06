{{-- Stat Card --}}
@props(['title' => '', 'value' => 0, 'icon' => '', 'trend' => null, 'color' => 'primary'])

@php
$colors = [
    'primary' => 'bg-primary-50 dark:bg-primary-900/20 text-primary-600',
    'accent' => 'bg-amber-50 dark:bg-amber-900/20 text-amber-600',
    'success' => 'bg-green-50 dark:bg-green-900/20 text-green-600',
    'danger' => 'bg-red-50 dark:bg-red-900/20 text-red-600',
    'info' => 'bg-blue-50 dark:bg-blue-900/20 text-blue-600',
];
@endphp

<div class="card p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ $title }}</p>
            <h3 class="text-2xl font-bold mt-1 text-gray-900 dark:text-white" x-data="counter" data-target="{{ $value }}" x-text="current">0</h3>
            @if($trend !== null)
                <p class="text-xs mt-1 {{ $trend >= 0 ? 'text-green-600' : 'text-red-500' }}">
                    {{ $trend >= 0 ? '↑' : '↓' }} {{ abs($trend) }}% dari bulan lalu
                </p>
            @endif
        </div>
        <div class="w-11 h-11 rounded-xl {{ $colors[$color] ?? $colors['primary'] }} flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
        </div>
    </div>
</div>
