<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- PWA: installable on Android/desktop via the manifest, and on
        iOS via the apple-* tags below (iOS doesn't read the manifest). -->
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <meta name="theme-color" content="#0B1E3D">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="CDSMS">
        <link rel="apple-touch-icon" href="{{ asset('images/pwa/icon-192.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|figtree:400,500,600|dancing-script:700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
            }
        </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-paper" x-data="{ sidebarOpen: false }">
            <div class="print:hidden">
                @include('layouts.navigation')
            </div>

            <div class="lg:pl-64">
                <!-- Mobile Top Bar -->
                <div class="sticky top-0 z-30 flex h-16 items-center gap-3 bg-navy px-4 print:hidden lg:hidden">
                    <button @click="sidebarOpen = true" class="inline-flex items-center justify-center p-2 -ml-2 rounded-md text-navy-300 hover:text-gold-300 hover:bg-white/5 focus:outline-none focus:bg-white/5 focus:text-gold-300 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                        <x-application-logo class="h-8 w-8 shrink-0 rounded-full ring-2 ring-gold-400" />
                        <span class="min-w-0">
                            <span class="block text-sm font-extrabold leading-tight text-white">CD<span class="text-gold-400">SMS</span></span>
                            <span class="block truncate text-[9px] leading-tight text-navy-300">{{ __('Driving School Management System') }}</span>
                        </span>
                    </a>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    @php
                        $topBarPendingApprovals = auth()->user()?->isDirector() ? \App\Http\Controllers\ApprovalCentreController::pendingCount() : 0;
                    @endphp
                    <header class="bg-navy print:hidden">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                            <div class="flex flex-wrap items-center gap-4">
                                <div class="flex-1 min-w-0">
                                    {{ $header }}
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <form method="GET" action="{{ route('students.index') }}" class="relative hidden md:block">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-navy-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                                        <input type="search" name="search" placeholder="{{ __('Search student, service, receipt...') }}" class="w-64 lg:w-80 rounded-lg border-0 bg-white/10 pl-9 pr-3 py-2 text-sm text-white placeholder:text-navy-300 focus:ring-2 focus:ring-gold-400/50">
                                    </form>

                                    @if (auth()->user()?->isDirector())
                                        <a href="{{ route('approvals.index') }}" class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-navy-200 hover:text-gold-300 hover:bg-white/5 transition">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                                            @if ($topBarPendingApprovals > 0)
                                                <span class="absolute top-1 right-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">{{ $topBarPendingApprovals }}</span>
                                            @endif
                                        </a>
                                    @endif

                                    <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-navy-200 hover:text-gold-300 hover:bg-white/5 transition">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>

        @if (auth()->user()?->isDirector())
            <div
                x-data="{
                    show: false,
                    snapshotKey: 'cdsms-expense-snapshot',
                    async check() {
                        try {
                            const response = await fetch('{{ route('expenses.last-updated') }}', {
                                headers: { 'Accept': 'application/json' },
                            });
                            if (! response.ok) return;

                            const data = await response.json();
                            const snapshot = `${data.count}:${data.last_updated_at}`;
                            const previous = localStorage.getItem(this.snapshotKey);

                            // Only alert on a change from a snapshot we've
                            // already seen - the very first check on a
                            // fresh browser just establishes the baseline,
                            // so opening the app doesn't itself look like
                            // an update.
                            if (previous !== null && previous !== snapshot) {
                                this.show = true;
                            }

                            localStorage.setItem(this.snapshotKey, snapshot);
                        } catch (error) {
                            console.warn('Expense update check failed:', error);
                        }
                    },
                    init() {
                        this.check();
                        setInterval(() => this.check(), 5 * 60 * 1000);
                    },
                }"
                x-show="show"
                x-transition
                class="fixed bottom-6 right-6 z-50 max-w-sm rounded-xl bg-navy px-5 py-4 text-white shadow-lg print:hidden"
                style="display: none;"
            >
                <div class="flex items-start gap-3">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gold-300">Expenses updated</p>
                        <p class="mt-1 text-sm text-navy-200">Incurred expenses have changed since you last checked.</p>
                        <a href="{{ route('expenses.index') }}" class="mt-2 inline-block text-sm font-medium text-gold-300 hover:text-gold-200">View Expenses &rarr;</a>
                    </div>
                    <button @click="show = false" class="text-navy-300 hover:text-white" aria-label="Dismiss">&times;</button>
                </div>
            </div>
        @endif

        @auth
            {{-- Idle screensaver: a branded full-screen overlay that
            appears after $idleMinutes of no mouse/keyboard/touch
            activity anywhere on the page, and clears on the next one. --}}
            <div
                x-data="{
                    idleMinutes: 10,
                    show: false,
                    time: '',
                    date: '',
                    idleTimer: null,
                    clockTimer: null,
                    updateClock() {
                        const now = new Date();
                        this.time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true });
                        this.date = now.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
                    },
                    resetIdleTimer() {
                        this.show = false;
                        clearTimeout(this.idleTimer);
                        this.idleTimer = setTimeout(() => { this.show = true; }, this.idleMinutes * 60 * 1000);
                    },
                    init() {
                        this.updateClock();
                        this.clockTimer = setInterval(() => this.updateClock(), 1000);
                        this.resetIdleTimer();
                        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach((eventName) => {
                            window.addEventListener(eventName, () => this.resetIdleTimer(), { passive: true });
                        });
                    },
                }"
                x-show="show"
                x-cloak
                x-transition.opacity.duration.500ms
                class="fixed inset-0 z-[9999] flex items-center justify-center cursor-pointer print:hidden"
                style="display: none; background: radial-gradient(circle at 50% 42%, #10264d 0%, #0B1E3D 45%, #071530 100%);"
            >
                <svg class="pointer-events-none absolute top-1/2 left-1/2 h-[640px] w-[640px] -mt-80 -ml-80 text-gold-400/[0.07] animate-[spin_90s_linear_infinite]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.4">
                    <circle cx="12" cy="12" r="9.5" />
                    <circle cx="12" cy="12" r="6.5" />
                    <path stroke-linecap="round" d="M12 2.5v4M12 17.5v4M2.5 12h4M17.5 12h4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M19.1 4.9l-2.8 2.8M7.7 16.3l-2.8 2.8" />
                </svg>

                <div class="relative flex flex-col items-center gap-5 px-6 text-center">
                    <div class="flex flex-col items-center gap-2.5">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gold-500/15 ring-1 ring-gold-400/30">
                            <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                        </span>
                        <p class="text-[13px] font-bold tracking-[0.18em] uppercase text-gold-400">{{ __('Classic Driving School') }}</p>
                    </div>

                    <div>
                        <p class="m-0 text-6xl sm:text-8xl font-extrabold leading-none tracking-tight text-white tabular-nums" x-text="time"></p>
                        <p class="mt-3.5 text-base text-navy-200" x-text="date"></p>
                    </div>

                    <p class="mt-1.5 max-w-sm text-sm italic text-navy-300">{{ __('"Safe Drivers. Better Roads. A Brighter Tomorrow."') }}</p>

                    <p class="mt-8 text-xs font-semibold tracking-[0.08em] uppercase text-gold-400 animate-pulse">{{ __('Tap anywhere or press any key to continue') }}</p>
                </div>
            </div>
        @endauth

        {{-- On a long form, a validation error can land far below the
        fold after the page reloads at the top - easy to miss, which
        then reads as "I submitted and nothing happened" rather than
        "fix this field." Jump straight to the first one instead. --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const firstError = document.querySelector('[data-form-error]');
                if (! firstError) return;

                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.classList.add('animate-pulse');
                setTimeout(() => firstError.classList.remove('animate-pulse'), 2000);
            });
        </script>
    </body>
</html>
