{{--
    Section 4 of the Service Applicants proposal: one overview of every
    service CDSMS offers besides driving lessons. Rendered by
    ServiceManagementDashboardController::index().
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Service Management') }}
        </h2>
    </x-slot>

    @php
        $walletIconPath = 'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75V9';
        $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
        $carIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5V12.75a4.504 4.504 0 0 0-4.5-4.5H3.375A1.125 1.125 0 0 0 2.25 9.375v4.5';
        $routePrefixes = ['drivers_license' => 'driver-license', 'learners_permit' => 'learners-permit', 'online_certificate' => 'online-certificate'];
        $categoryIcon = $idCardIconPath;
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative overflow-hidden bg-navy p-6 sm:p-8">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-500/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>

                    <div class="relative flex items-center gap-4 mb-6">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $idCardIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ __('Service Management') }}</h3>
                            <p class="text-sm text-gray-400">{{ __('Everyone who comes in for a service, without necessarily enrolling for driving lessons') }}</p>
                        </div>
                    </div>

                    <div class="relative grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ([
                            ['value' => $totalApplicants, 'label' => 'Total Service Applicants', 'href' => route('service-applicants.index')],
                            ['value' => $overall['total'], 'label' => 'Total Applications', 'href' => route('service-management.applications')],
                            ['value' => $overall['completed'], 'label' => 'Completed', 'href' => route('service-management.applications', ['completed' => 1])],
                            ['value' => $overall['pending'], 'label' => 'Pending', 'href' => route('service-management.applications', ['completed' => 0])],
                        ] as $tile)
                            <a href="{{ $tile['href'] }}" class="flex flex-col items-center text-center rounded-xl bg-white/5 ring-1 ring-gold-400/30 p-4 hover:bg-white/10 transition">
                                <p class="text-2xl font-extrabold text-gold-400">{{ $tile['value'] }}</p>
                                <p class="text-xs text-gray-400">{{ __($tile['label']) }}</p>
                            </a>
                        @endforeach
                    </div>

                    @if (auth()->user()->isDirector())
                        <div class="relative grid grid-cols-2 gap-3 mt-3">
                            <a href="{{ route('service-management.applications') }}" class="rounded-xl bg-white/5 ring-1 ring-gold-400/30 p-4 text-center hover:bg-white/10 transition">
                                <p class="text-xl font-extrabold text-white">₦{{ number_format($overall['revenue'], 2) }}</p>
                                <p class="text-xs text-gray-400">{{ __('Total Service Revenue') }}</p>
                            </a>
                            <a href="{{ route('service-management.applications', ['outstanding' => 1]) }}" class="rounded-xl bg-white/5 ring-1 ring-gold-400/30 p-4 text-center hover:bg-white/10 transition">
                                <p class="text-xl font-extrabold text-white">₦{{ number_format($overall['outstanding'], 2) }}</p>
                                <p class="text-xs text-gray-400">{{ __('Total Outstanding') }}</p>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($routePrefixes as $category => $routePrefix)
                    @php $card = $cards[$category]; @endphp
                    <div class="rounded-xl ring-1 ring-gray-200 bg-white p-5 hover:ring-gold-300 transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $categoryIcon }}" /></svg>
                            </span>
                            <a href="{{ route("{$routePrefix}.applicants") }}" class="inline-flex items-center gap-1 rounded-lg bg-navy hover:bg-navy-600 px-2.5 py-1 text-xs font-bold text-gold-400 transition">{{ __('Register') }} →</a>
                        </div>
                        <p class="text-sm font-bold text-gray-900">{{ __($categories[$category]) }}</p>
                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-gray-500">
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

                <div class="block rounded-xl ring-1 ring-gray-200 bg-gray-50 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-200 text-gray-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $idCardIconPath }}" /></svg>
                        </span>
                        <span class="inline-flex items-center rounded-lg bg-gray-200 px-2.5 py-1 text-xs font-bold text-gray-600">{{ __('Coming Soon') }}</span>
                    </div>
                    <p class="text-sm font-bold text-gray-700">{{ __($categories['school_certificate']) }}</p>
                    <p class="mt-3 text-xs text-gray-500">{{ __('Registration for this category has not been built yet.') }}</p>
                </div>

                <a href="{{ route('students.index') }}" class="block rounded-xl ring-1 ring-gray-200 bg-white p-5 hover:ring-gold-300 hover:bg-gold-50/40 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $carIconPath }}" /></svg>
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-lg bg-navy px-2.5 py-1 text-xs font-bold text-gold-400">{{ __('Open') }} →</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900">{{ __('Driving Lessons') }}</p>
                    <p class="mt-3 text-xs text-gray-500">{{ __('Managed in the Students section, not here.') }}</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
