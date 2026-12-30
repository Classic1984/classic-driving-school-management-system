@props(['active' => false, 'icon' => null, 'light' => false])

@php
    if ($light) {
        $classes = $active
            ? 'flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-start text-sm font-bold text-navy bg-gradient-to-r from-gold-100 to-gold-50 ring-1 ring-gold-200 transition duration-150 ease-in-out'
            : 'flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-start text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition duration-150 ease-in-out';
        $iconClasses = $active ? 'text-gold-600' : 'text-gray-400';
        $chevronClasses = 'text-gray-300';
    } else {
        $classes = $active
            ? 'flex items-center gap-3 w-full px-4 py-2 rounded-lg text-start text-sm font-semibold text-gold-200 bg-gold-500/15 focus:outline-none focus:text-gold-200 focus:bg-gold-500/15 transition duration-150 ease-in-out'
            : 'flex items-center gap-3 w-full px-4 py-2 rounded-lg text-start text-sm font-medium text-navy-200 hover:text-white hover:bg-white/5 focus:outline-none focus:text-white focus:bg-white/5 transition duration-150 ease-in-out';
        $iconClasses = $active ? 'text-gold-300' : 'text-navy-300';
        $chevronClasses = 'text-navy-400';
    }
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <svg class="h-5 w-5 shrink-0 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            @foreach ((array) $icon as $segment)
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $segment }}" />
            @endforeach
        </svg>
    @endif
    <span class="flex-1 truncate">{{ $slot }}</span>
    @if ($light)
        <svg class="h-4 w-4 shrink-0 {{ $chevronClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
    @endif
</a>
