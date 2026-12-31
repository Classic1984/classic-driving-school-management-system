<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('CDSMS is Classic Driving School & Son\'s management system — students, training, fleet, payments, payroll, and reports in one place.') }}">

        <title>{{ __('CDSMS') }} — {{ __('Classic Driving School Management System') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <meta name="theme-color" content="#0B1E3D">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="CDSMS">
        <link rel="apple-touch-icon" href="{{ asset('images/pwa/icon-192.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-navy-800 antialiased bg-paper" x-data="{ mobileNavOpen: false }">

        {{-- Header --}}
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-line">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between h-20">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10" />
                    <div>
                        <p class="text-base font-extrabold tracking-wide text-navy-800">{{ __('CLASSIC') }} <span class="text-gold-600">{{ __('DRIVING SCHOOL') }}</span></p>
                        <p class="text-[10px] font-bold tracking-[0.2em] text-gray-400">{{ __('MANAGEMENT SYSTEM') }}</p>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600">
                    <a href="#modules" class="hover:text-navy-800 transition">{{ __('Modules') }}</a>
                    <a href="#why" class="hover:text-navy-800 transition">{{ __('Why CDSMS') }}</a>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-navy px-5 py-2.5 text-sm font-bold text-white hover:bg-navy-700 transition">
                            {{ __('Go to Dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-5 py-2.5 text-sm font-bold text-navy transition">
                            {{ __('Sign In') }}
                        </a>
                    @endauth
                </div>

                <button type="button" @click="mobileNavOpen = !mobileNavOpen" class="md:hidden flex h-10 w-10 items-center justify-center rounded-lg text-navy-800">
                    <svg x-show="!mobileNavOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
                    <svg x-show="mobileNavOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div x-show="mobileNavOpen" x-cloak class="md:hidden border-t border-line bg-white px-6 py-4 space-y-3">
                <a href="#modules" @click="mobileNavOpen = false" class="block text-sm font-semibold text-gray-600">{{ __('Modules') }}</a>
                <a href="#why" @click="mobileNavOpen = false" class="block text-sm font-semibold text-gray-600">{{ __('Why CDSMS') }}</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center rounded-lg bg-navy px-5 py-2.5 text-sm font-bold text-white">{{ __('Go to Dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center rounded-lg bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy">{{ __('Sign In') }}</a>
                @endauth
            </div>
        </header>

        {{-- Hero --}}
        <section class="relative overflow-hidden text-white" style="background: radial-gradient(circle at 25% 15%, #15356b 0%, #0B1E3D 55%, #071530 100%);">
            <div class="pointer-events-none absolute -right-24 -top-24 h-[480px] w-[480px] rounded-full" style="background: radial-gradient(circle, rgba(201,166,107,0.18) 0%, rgba(201,166,107,0) 70%);"></div>
            <div class="pointer-events-none absolute -left-32 bottom-0 h-[420px] w-[420px] rounded-full" style="background: radial-gradient(circle, rgba(201,166,107,0.10) 0%, rgba(201,166,107,0) 70%);"></div>
            <svg class="pointer-events-none absolute right-10 bottom-0 h-64 w-64 text-gold-500/[0.08]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.4">
                <circle cx="12" cy="12" r="9.5" /><circle cx="12" cy="12" r="6.5" />
                <path stroke-linecap="round" d="M12 2.5v4M12 17.5v4M2.5 12h4M17.5 12h4" />
            </svg>

            <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-20 sm:py-28 text-center">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold tracking-widest text-gold-400 uppercase">{{ __('Classic Driving School & Son Nigeria Limited') }}</p>
                <p class="mt-6 text-sm italic text-gold-400">{{ __('"Safe Drivers. Better Roads. A Brighter Tomorrow."') }}</p>
                <h1 class="mt-3 text-4xl sm:text-6xl font-extrabold leading-tight">
                    {{ __('One system to run the') }} <span class="text-gold-400">{{ __('whole school') }}</span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-base sm:text-lg text-navy-200">
                    {{ __('CDSMS brings students, training, your fleet, payments, payroll, and reporting into a single, secure workspace — built for the way a driving school actually runs.') }}
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-8 py-3.5 text-sm font-bold text-navy transition">
                            {{ __('Go to Dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-8 py-3.5 text-sm font-bold text-navy transition">
                            {{ __('Sign In to Your Workspace') }}
                        </a>
                    @endauth
                    <a href="#modules" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg ring-1 ring-white/25 hover:bg-white/10 px-8 py-3.5 text-sm font-bold text-white transition">
                        {{ __('See What It Does') }}
                    </a>
                </div>
            </div>
        </section>

        {{-- Modules --}}
        <section id="modules" class="max-w-7xl mx-auto px-6 lg:px-8 py-20 sm:py-24">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-xs font-bold tracking-widest text-gold-600 uppercase">{{ __('Every Department, One Place') }}</p>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-navy-800">{{ __('Built around how the school really works') }}</h2>
            </div>

            @php
                $modules = [
                    ['title' => 'Students & Enrollment', 'desc' => 'Registration, course progress, status, and full student records in one profile.', 'path' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z'],
                    ['title' => 'Training & Attendance', 'desc' => 'Theory classes, practical sessions, and check-ins tracked against each student\'s progress.', 'path' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25'],
                    ['title' => 'Fleet & Instructors', 'desc' => 'Vehicles, maintenance, and instructor assignments kept current and accountable.', 'path' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                    ['title' => 'Payments & Billing', 'desc' => 'Course fees, service payments, receipts, and refunds — fully filterable and exportable.', 'path' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z'],
                    ['title' => 'Payroll & Expenses', 'desc' => 'Staff salaries, payroll runs, and school expenses, all feeding a single general ledger.', 'path' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ['title' => 'Reports & Insights', 'desc' => 'Financial statements, trial balance, and activity logs, always a click away.', 'path' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z'],
                ];
            @endphp

            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($modules as $module)
                    <div class="group rounded-2xl bg-white ring-1 ring-gray-200 p-7 hover:ring-gold-300 hover:shadow-md transition">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy text-gold-400 group-hover:bg-gold-500 group-hover:text-navy transition">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $module['path'] }}" /></svg>
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-navy-800">{{ __($module['title']) }}</h3>
                        <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ __($module['desc']) }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Why CDSMS --}}
        <section id="why" class="bg-white border-y border-line">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 sm:py-24 grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
                <div>
                    <p class="text-xs font-bold tracking-widest text-gold-600 uppercase">{{ __('Why CDSMS') }}</p>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-navy-800">{{ __('Purpose-built for a real driving school') }}</h2>
                    <p class="mt-5 text-gray-500 leading-relaxed">
                        {{ __('Every record in CDSMS — a student, a payment, a payroll run, a vehicle — stays connected to the rest of the school\'s operations, so the numbers in your reports always match what actually happened on the ground.') }}
                    </p>

                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            'Role-based access for Directors, Secretaries, Accountants, and Instructors',
                            'A single general ledger behind every financial report',
                            'Works on desktop at the front desk and on a phone in the field',
                        ] as $point)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                </span>
                                <span class="text-sm text-gray-600">{{ __($point) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl p-10 text-white" style="background: radial-gradient(circle at 70% 20%, #15356b 0%, #0B1E3D 60%, #071530 100%);">
                    <x-application-logo class="h-14 w-14" />
                    <p class="mt-6 text-2xl font-extrabold leading-snug">{{ __('Everything the front desk, the classroom, and the finance office need — in sync.') }}</p>
                    <p class="mt-4 text-sm text-navy-200">{{ __('CDSMS is built in-house for Classic Driving School & Son, and evolves as the school does.') }}</p>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="max-w-7xl mx-auto px-6 lg:px-8 py-20 sm:py-24 text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy-800">{{ __('Ready to sign in?') }}</h2>
            <p class="mt-3 text-gray-500">{{ __('Use your staff credentials to access your workspace.') }}</p>
            <div class="mt-8">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-navy hover:bg-navy-700 px-8 py-3.5 text-sm font-bold text-white transition">
                        {{ __('Go to Dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-8 py-3.5 text-sm font-bold text-navy transition">
                        {{ __('Sign In') }}
                    </a>
                @endauth
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-navy text-navy-200">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-8 w-8" />
                    <p class="text-sm font-semibold text-white">{{ __('Classic Driving School & Son Nigeria Limited') }}</p>
                </div>
                <p class="text-xs">&copy; {{ now()->year }} {{ __('CDSMS. All rights reserved.') }}</p>
            </div>
        </footer>

        @include('partials.push-notifications')
    </body>
</html>
