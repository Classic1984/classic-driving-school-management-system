{{--
    Section 4 of the Service Applicants proposal: one overview of every
    service CDSMS offers besides driving lessons. Rendered by
    ServiceManagementDashboardController::index(). Driving Lessons is the
    one card that links to the existing Student section instead of a
    registration flow of its own.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Service Management') }}
        </h2>
    </x-slot>

    @php
        $graduationCapIconPath = 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
        $monitorIconPath = 'M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25';
        $badgeCheckIconPath = 'M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z';
        $carIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5V12.75a4.504 4.504 0 0 0-4.5-4.5H3.375A1.125 1.125 0 0 0 2.25 9.375v4.5';
        $peopleIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
        $documentIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $clockIconPath = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $walletIconPath = 'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75V9';
        $warningIconPath = 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $chevronDownIconPath = 'm19.5 8.25-7.5 7.5-7.5-7.5';
        $plusIconPath = 'M12 4.5v15m7.5-7.5h-15';

        $categoryMeta = [
            'drivers_license' => ['route' => 'driver-license', 'icon' => $idCardIconPath],
            'learners_permit' => ['route' => 'learners-permit', 'icon' => null],
            'online_certificate' => ['route' => 'online-certificate', 'icon' => $monitorIconPath],
            'school_certificate' => ['route' => 'school-certificate', 'icon' => $badgeCheckIconPath],
        ];
        $categoryDescriptions = [
            'drivers_license' => 'Application and processing.',
            'learners_permit' => 'Application and processing.',
            'online_certificate' => 'Digital certificate processing.',
            'school_certificate' => 'Driving school certificate issuance.',
        ];
        $periods = ['all_time' => 'All Time', 'today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'];
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $graduationCapIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Service Management') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage all non-training services, applications, and certificates.') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            {{ $periodLabel }}
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chevronDownIconPath }}" /></svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-1 w-40 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-20 text-left">
                            @foreach ($periods as $value => $label)
                                <a href="{{ route('service-management.index', ['period' => $value]) }}" class="block px-3 py-1.5 text-sm {{ $period === $value ? 'font-bold text-gold-700 bg-gold-50' : 'text-gray-700 hover:bg-gray-50' }}">{{ __($label) }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="inline-flex items-center gap-1.5 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plusIconPath }}" /></svg>
                            {{ __('Register Service') }}
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-1 w-56 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-20 text-left">
                            @foreach ($categoryMeta as $category => $meta)
                                <a href="{{ route("{$meta['route']}.index") }}" class="block px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">{{ __($categories[$category]) }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl bg-navy p-6 sm:p-10">
                <svg class="pointer-events-none absolute right-6 top-6 h-24 w-24 text-gold-400/10 sm:h-32 sm:w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $idCardIconPath }}" /></svg>
                <svg class="pointer-events-none absolute right-20 bottom-4 h-20 w-20 text-gold-400/10 sm:right-32 sm:h-28 sm:w-28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentIconPath }}" /></svg>
                <svg class="pointer-events-none absolute right-0 bottom-0 h-16 w-16 text-gold-400/10 sm:h-24 sm:w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $badgeCheckIconPath }}" /></svg>

                <div class="relative max-w-xl">
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl">{{ __('Service Management') }}</h2>
                    <p class="mt-3 text-sm text-gray-300 sm:text-base">{{ __("Handle Driver's License, Learner's Permit, Certificates and other services efficiently.") }}</p>
                    <div class="mt-5 h-1.5 w-16 rounded-full bg-gold-500"></div>
                </div>

                <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-10 w-full text-gold-500/20" viewBox="0 0 1440 100" preserveAspectRatio="none"><path fill="currentColor" d="M0,70 C320,110 760,20 1440,70 L1440,100 L0,100 Z" /></svg>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <a href="{{ route('service-applicants.index') }}" class="rounded-xl bg-navy p-5 hover:bg-navy-700 transition">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $peopleIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold text-white">{{ $totalApplicants }}</p>
                    <p class="text-xs text-gray-400">{{ __('Total Service Applicants') }}</p>
                </a>
                <a href="{{ route('service-management.applications', ['period' => $period, 'date' => $date]) }}" class="rounded-xl bg-green-50 ring-1 ring-green-100 p-5 hover:ring-green-300 transition">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold text-green-700">{{ $overall['total'] }}</p>
                    <p class="text-xs text-green-700/70">{{ __('Total Applications') }}</p>
                </a>
                <a href="{{ route('service-management.applications', ['period' => $period, 'date' => $date, 'completed' => 1]) }}" class="rounded-xl bg-blue-50 ring-1 ring-blue-100 p-5 hover:ring-blue-300 transition">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold text-blue-700">{{ $overall['completed'] }}</p>
                    <p class="text-xs text-blue-700/70">{{ __('Completed') }}</p>
                </a>
                <a href="{{ route('service-management.applications', ['period' => $period, 'date' => $date, 'completed' => 0]) }}" class="rounded-xl bg-red-50 ring-1 ring-red-100 p-5 hover:ring-red-300 transition">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold text-red-700">{{ $overall['pending'] }}</p>
                    <p class="text-xs text-red-700/70">{{ __('Pending') }}</p>
                </a>
            </div>

            @if (auth()->user()->isDirector())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('service-management.applications', ['period' => $period, 'date' => $date]) }}" class="relative overflow-hidden flex items-center gap-4 rounded-xl bg-navy p-5 hover:bg-navy-700 transition">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400">
                            <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                        </span>
                        <div>
                            <p class="text-xl font-extrabold text-white">₦{{ number_format($overall['revenue'], 2) }}</p>
                            <p class="text-xs text-gray-400">{{ __('Total Service Revenue') }}</p>
                        </div>
                    </a>
                    <a href="{{ route('service-management.applications', ['period' => $period, 'date' => $date, 'outstanding' => 1]) }}" class="relative overflow-hidden flex items-center justify-between gap-4 rounded-xl bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 p-5 hover:brightness-105 transition">
                        <div class="flex items-center gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/40 text-navy">
                                <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                            </span>
                            <div>
                                <p class="text-xl font-extrabold text-navy">₦{{ number_format($overall['outstanding'], 2) }}</p>
                                <p class="text-xs text-navy/70">{{ __('Total Outstanding') }}</p>
                            </div>
                        </div>
                        <svg class="h-6 w-6 shrink-0 text-navy/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $warningIconPath }}" /></svg>
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach (['drivers_license', 'learners_permit', 'online_certificate'] as $category)
                    @php $card = $cards[$category]; $routePrefix = $categoryMeta[$category]['route']; $icon = $categoryMeta[$category]['icon']; @endphp
                    <div class="rounded-xl ring-1 ring-gray-200 bg-white p-5 hover:ring-gold-300 transition">
                        <div class="flex items-center justify-between mb-3">
                            @if ($icon)
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" /></svg>
                                </span>
                            @else
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-600 font-extrabold text-lg">L</span>
                            @endif
                            <a href="{{ route("{$routePrefix}.index") }}" class="inline-flex items-center gap-1 rounded-lg bg-navy hover:bg-navy-600 px-2.5 py-1 text-xs font-bold text-gold-400 transition">{{ __('Register') }} →</a>
                        </div>
                        <p class="text-sm font-bold text-gray-900">{{ __($categories[$category]) }}</p>
                        <p class="text-xs text-gray-500">{{ __($categoryDescriptions[$category]) }}</p>
                        <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-2 gap-2 text-xs text-gray-500">
                            <a href="{{ route("{$routePrefix}.applicants") }}" class="hover:underline hover:text-gold-600">{{ __('Total') }}: <span class="font-semibold text-gray-800">{{ $card['total'] }}</span></a>
                            <a href="{{ route("{$routePrefix}.applicants", ['completed' => 0]) }}" class="hover:underline hover:text-gold-600">{{ __('Pending') }}: <span class="font-semibold text-gray-800">{{ $card['pending'] }}</span></a>
                            <a href="{{ route("{$routePrefix}.applicants", ['completed' => 1]) }}" class="hover:underline hover:text-gold-600">{{ __('Completed') }}: <span class="font-semibold text-gray-800">{{ $card['completed'] }}</span></a>
                            @if (auth()->user()->isDirector())
                                <a href="{{ route("{$routePrefix}.applicants", ['outstanding' => 1]) }}" class="hover:underline">{{ __('Outstanding') }}: <span class="font-semibold text-red-600">₦{{ number_format($card['outstanding'], 2) }}</span></a>
                            @endif
                        </div>
                        @if (auth()->user()->isDirector())
                            <a href="{{ route("{$routePrefix}.applicants") }}" class="mt-3 pt-3 border-t border-gray-100 text-xs text-gray-400 hover:underline block">{{ __('Revenue') }}: <span class="font-semibold text-gray-800">₦{{ number_format($card['revenue'], 2) }}</span></a>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @php $card = $cards['school_certificate']; $routePrefix = $categoryMeta['school_certificate']['route']; @endphp
                <div class="rounded-xl ring-1 ring-gray-200 bg-white p-5 hover:ring-gold-300 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $badgeCheckIconPath }}" /></svg>
                        </span>
                        <a href="{{ route("{$routePrefix}.index") }}" class="inline-flex items-center gap-1 rounded-lg bg-navy hover:bg-navy-600 px-2.5 py-1 text-xs font-bold text-gold-400 transition">{{ __('Register') }} →</a>
                    </div>
                    <p class="text-sm font-bold text-gray-900">{{ __($categories['school_certificate']) }}</p>
                    <p class="text-xs text-gray-500">{{ __($categoryDescriptions['school_certificate']) }}</p>
                    <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-2 gap-2 text-xs text-gray-500">
                        <a href="{{ route("{$routePrefix}.applicants") }}" class="hover:underline hover:text-gold-600">{{ __('Total') }}: <span class="font-semibold text-gray-800">{{ $card['total'] }}</span></a>
                        <a href="{{ route("{$routePrefix}.applicants", ['completed' => 0]) }}" class="hover:underline hover:text-gold-600">{{ __('Pending') }}: <span class="font-semibold text-gray-800">{{ $card['pending'] }}</span></a>
                        <a href="{{ route("{$routePrefix}.applicants", ['completed' => 1]) }}" class="hover:underline hover:text-gold-600">{{ __('Completed') }}: <span class="font-semibold text-gray-800">{{ $card['completed'] }}</span></a>
                        @if (auth()->user()->isDirector())
                            <a href="{{ route("{$routePrefix}.applicants", ['outstanding' => 1]) }}" class="hover:underline">{{ __('Outstanding') }}: <span class="font-semibold text-red-600">₦{{ number_format($card['outstanding'], 2) }}</span></a>
                        @endif
                    </div>
                    @if (auth()->user()->isDirector())
                        <a href="{{ route("{$routePrefix}.applicants") }}" class="mt-3 pt-3 border-t border-gray-100 text-xs text-gray-400 hover:underline block">{{ __('Revenue') }}: <span class="font-semibold text-gray-800">₦{{ number_format($card['revenue'], 2) }}</span></a>
                    @endif
                </div>

                <a href="{{ route('students.index') }}" class="block rounded-xl ring-1 ring-gray-200 bg-white p-5 hover:ring-gold-300 hover:bg-gold-50/40 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $carIconPath }}" /></svg>
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-lg bg-navy px-2.5 py-1 text-xs font-bold text-gold-400">{{ __('Open') }} →</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900">{{ __('Driving Lessons') }}</p>
                    <p class="text-xs text-gray-500">{{ __('Training service (managed in Students module).') }}</p>
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-start gap-2 text-xs text-gray-500">
                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
                        <span>{{ __('Driving lessons are managed in the Students section, not here.') }}</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
