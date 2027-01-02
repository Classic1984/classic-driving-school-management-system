@php
    $newLeadsCount = auth()->user() ? \App\Models\Lead::where('status', 'new')->count() : 0;

    $icons = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
        'people' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
        'cube' => 'M21 7.5 12 2.25 3 7.5m18 0-9 5.25M21 7.5v9L12 21.75M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'chat' => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.769Z',
        'open-book' => 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
        'person-badge' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z',
        'car' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12',
        'id-card' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0',
        'book' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25',
        'cash' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
        'wallet' => 'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75V9',
        'document-report' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        'document-folded' => 'M9 12h6m-6 3h6m-6 3h6M6 21h12a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 18 4.5h-7.5L6 9v9.75A2.25 2.25 0 0 0 8.25 21H6Z',
        'chart-bar' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
        'trending-up' => 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.519l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941',
        'scale' => 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
        'clipboard' => 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5',
        'check-in' => 'M4 7V5a1 1 0 0 1 1-1h2M4 17v2a1 1 0 0 0 1 1h2m10-14h2a1 1 0 0 1 1 1v2m-3 11h2a1 1 0 0 0 1-1v-2M4 12h16',
        'shield-check' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        'cog' => ['M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28Z', 'M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'],
        'calendar-x' => ['M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5', 'm13.5 15 3 3m0-3-3 3'],
        'clock' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'camera' => 'M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.823 1.316Z M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z',
        'building' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21',
        'bell' => 'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0',
        'logout' => 'M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H3',
        'user-circle' => 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
    ];

    // A thin decorative gold wave, used once under the header and once
    // pinned to the bottom of the drawer - purely ornamental.
    $goldWave = '<svg class="h-3 w-full shrink-0 text-gold-500" viewBox="0 0 400 16" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 8c50 9 150-9 200 0s150 9 200 0" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke" /></svg>';

    // A sub-nav "section" bar (e.g. Training Management) - a gold-outlined pill with its own icon.
    $sectionBar = fn (array|string $icon, string $label) => '
        <p class="relative mt-5 mb-1 flex items-center gap-2 rounded-lg ring-1 ring-gold-500/50 bg-navy-800/60 px-3 py-2">
            <svg class="h-4 w-4 shrink-0 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">'
            . collect((array) $icon)->map(fn ($segment) => '<path stroke-linecap="round" stroke-linejoin="round" d="'.$segment.'" />')->implode('')
            . '</svg>
            <span class="text-xs font-bold uppercase tracking-wider text-white">' . __($label) . '</span>
        </p>
    ';
@endphp

<!-- Mobile backdrop -->
<div @click="sidebarOpen = false" :class="{ 'block': sidebarOpen, 'hidden': ! sidebarOpen }" class="hidden fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

<!-- Sidebar -->
<aside
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': ! sidebarOpen }"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-navy transition-transform duration-200 ease-in-out lg:translate-x-0"
>
    <div class="relative shrink-0 px-4 pt-5 pb-4">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                <x-application-logo class="h-12 w-12 shrink-0 rounded-full ring-2 ring-gold-400" />
                <span class="min-w-0">
                    <span class="block text-lg font-extrabold leading-tight text-white">CD<span class="text-gold-400">SMS</span></span>
                    <span class="block truncate text-[11px] leading-tight text-navy-300">{{ __('Driving School Management System') }}</span>
                </span>
            </a>
            <button @click="sidebarOpen = false" class="shrink-0 text-navy-300 hover:text-gold-300 lg:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {!! $goldWave !!}

        <a href="{{ route('profile.edit') }}" class="mt-4 flex items-center gap-3 rounded-xl bg-navy-800/60 ring-1 ring-gold-500/40 px-3 py-2.5 hover:bg-navy-800 transition">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-900 ring-2 ring-gold-400 text-gold-300">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['user-circle'] }}" /></svg>
            </span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-extrabold uppercase tracking-wide text-white">{{ Auth::user()->role }}</span>
                <span class="block truncate text-[11px] text-navy-300">{{ Auth::user()->email }}</span>
            </span>
            <svg class="h-4 w-4 shrink-0 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto bg-navy px-3 py-2 space-y-1">
        <x-responsive-nav-link :icon="$icons['dashboard']" :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :icon="$icons['people']" :href="route('students.index')" :active="request()->routeIs('students.*')">
            {{ __('Students') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :icon="$icons['cube']" :href="route('service-management.index')" :active="request()->routeIs('service-management.*', 'driver-license.*', 'learners-permit.*', 'online-certificate.*', 'school-certificate.*', 'service-applicants.*')">
            {{ __('Service Management') }}
        </x-responsive-nav-link>
        <x-responsive-nav-link :icon="$icons['chat']" :href="route('leads.index')" :active="request()->routeIs('leads.*')">
            <span class="flex-1 flex items-center justify-between gap-2">
                {{ __('Leads') }}
                @if ($newLeadsCount > 0)
                    <span class="inline-flex items-center justify-center rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold text-white">{{ $newLeadsCount }}</span>
                @endif
            </span>
        </x-responsive-nav-link>

        {!! $sectionBar($icons['car'], 'Training Management') !!}
        <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['open-book']" :href="route('courses.index')" :active="request()->routeIs('courses.*')">
                    {{ __('Courses') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['person-badge']" :href="route('instructors.index')" :active="request()->routeIs('instructors.*')">
                    {{ __('Instructors') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['car']" :href="route('vehicles.index')" :active="request()->routeIs('vehicles.*')">
                    {{ __('Vehicles') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['id-card']" :href="route('enrolled-trainees.index')" :active="request()->routeIs('enrolled-trainees.*') || request()->routeIs('attendances.*') || request()->routeIs('students.training-record')">
                    {{ __('Student Login Training') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['book']" :href="route('theory-classes.index')" :active="request()->routeIs('theory-classes.*')">
                    {{ __('Theory Classes') }}
                </x-responsive-nav-link>
            </div>
        </div>

        {!! $sectionBar($icons['wallet'], 'Financial Management') !!}
        <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['cash']" :href="auth()->user()->isDirector() ? route('payments.index') : route('payments.record.create')" :active="request()->routeIs('payments.*')">
                    {{ __('Payments') }}
                </x-responsive-nav-link>
            </div>
            @if (auth()->user()->isDirector() || auth()->user()->isAccountant())
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['wallet']" :href="route('smart-finance.index')" :active="request()->routeIs('smart-finance.*')">
                        {{ __('Smart Finance') }}
                    </x-responsive-nav-link>
                </div>
            @endif
            @if (auth()->user()->isDirector())
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['document-report']" :href="route('finance.summary')" :active="request()->routeIs('finance.*')">
                        {{ __('Financial Reports') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['chart-bar']" :href="route('general-ledger.index')" :active="request()->routeIs('general-ledger.*')">
                        {{ __('General Ledger') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['document-folded']" :href="route('financial-statements.index')" :active="request()->routeIs('financial-statements.*')">
                        {{ __('Financial Statements') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['cash']" :href="route('payroll.index')" :active="request()->routeIs('payroll.*')">
                        {{ __('Payroll') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['scale']" :href="route('bank-reconciliation.index')" :active="request()->routeIs('bank-reconciliation.*')">
                        {{ __('Bank Reconciliation') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['trending-up']" :href="route('expenses.create', ['category' => 'investment_return'])" :active="request()->routeIs('expenses.create') && request()->query('category') === 'investment_return'">
                        {{ __('Investment Return') }}
                    </x-responsive-nav-link>
                </div>
            @endif
        </div>

        @if (auth()->user()->isDirector() || auth()->user()->isAccountant())
            {!! $sectionBar($icons['cash'], 'Daily Expense Management') !!}
            <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['cash']" :href="route('expenses.index')" :active="request()->routeIs('expenses.*') && ! request()->routeIs('expenses.budgets.*') && ! (request()->routeIs('expenses.create') && request()->query('category') === 'investment_return')">
                        {{ __('Expenses') }}
                    </x-responsive-nav-link>
                </div>
                @if (auth()->user()->isDirector())
                    <div class="relative">
                        <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                        <x-responsive-nav-link :icon="$icons['chart-bar']" :href="route('expenses.budgets.index')" :active="request()->routeIs('expenses.budgets.*')">
                            {{ __('Budgets') }}
                        </x-responsive-nav-link>
                    </div>
                    <div class="relative">
                        <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                        <x-responsive-nav-link :icon="$icons['document-folded']" :href="route('expenses.categories.index')" :active="request()->routeIs('expenses.categories.*')">
                            {{ __('Categories') }}
                        </x-responsive-nav-link>
                    </div>
                @endif
            </div>
        @endif

        {!! $sectionBar($icons['cube'], 'Other Services') !!}
        <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['clipboard']" :href="route('certificates.index')" :active="request()->routeIs('certificates.*')">
                    {{ __('Certificates') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['check-in']" :href="route('front-desk.check-in')" :active="request()->routeIs('front-desk.check-in')">
                    {{ __('Front Desk Check-In') }}
                </x-responsive-nav-link>
            </div>
            @if (auth()->user()->isDirector())
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['shield-check']" :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                        {{ __('Approval Centre') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['cog']" :href="route('services.index')" :active="request()->routeIs('services.*')">
                        {{ __('Services') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['calendar-x']" :href="route('theory-class-cancellations.index')" :active="request()->routeIs('theory-class-cancellations.*')">
                        {{ __('Theory Class') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['clock']" :href="route('activity-log.index')" :active="request()->routeIs('activity-log.*')">
                        {{ __('Activity Log') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['chat']" :href="route('message-log.index')" :active="request()->routeIs('message-log.*')">
                        {{ __('Message Log') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['camera']" :href="route('desk-stations.index')" :active="request()->routeIs('desk-stations.*')">
                        {{ __('Desk Stations') }}
                    </x-responsive-nav-link>
                </div>
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link :icon="$icons['people']" :href="route('users.index')" :active="request()->routeIs('users.*')">
                        {{ __('Staff & Permissions') }}
                    </x-responsive-nav-link>
                </div>
            @endif
        </div>

        @if (auth()->user()->isDirector())
            {!! $sectionBar($icons['building'], 'Corporate') !!}
            <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
                <div class="relative">
                    <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                    <x-responsive-nav-link
                        :icon="$icons['building']"
                        :href="route('corporate-companies.index')"
                        :active="request()->routeIs('corporate-companies.*', 'corporate-quotations.*', 'corporate-invoices.*', 'corporate-payments.*', 'corporate-invoice-settings.*')"
                    >
                        {{ __('Companies') }}
                    </x-responsive-nav-link>
                </div>
            </div>
        @endif

        {!! $sectionBar($icons['cog'], 'System & Settings') !!}
        <div class="relative ml-[13px] space-y-1 border-l-2 border-gold-500/30 py-1 pl-4">
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                @include('partials.push-notifications', ['sidebar' => true])
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <x-responsive-nav-link :icon="$icons['user-circle']" :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
            </div>
            <div class="relative">
                <span class="absolute -left-[21px] top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-gold-400 ring-4 ring-navy"></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :icon="$icons['logout']" :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </nav>

    {!! $goldWave !!}
</aside>
