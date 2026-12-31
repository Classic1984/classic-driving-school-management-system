@props(['active' => false, 'icon' => null])

@php
    $classes = $active
        ? 'flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-start text-sm font-extrabold text-navy bg-gradient-to-r from-gold-500 to-gold-400 focus:outline-none transition duration-150 ease-in-out'
        : 'flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-start text-sm font-semibold text-white hover:bg-white/5 focus:outline-none focus:bg-white/5 transition duration-150 ease-in-out';
    $iconClasses = $active ? 'text-navy' : 'text-white';
    $chevronClasses = $active ? 'text-navy/60' : 'text-gold-400/70';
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
    <svg class="h-4 w-4 shrink-0 {{ $chevronClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
</a>
