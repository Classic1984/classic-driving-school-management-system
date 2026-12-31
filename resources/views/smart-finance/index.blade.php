<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Smart Finance') }}
        </h2>
    </x-slot>

    @php
        $walletIconPath = 'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75V9';
        $cogIconPath = 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
        $transferIconPath = 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $chevronDownIconPath = 'm19.5 8.25-7.5 7.5-7.5-7.5';
        $plusIconPath = 'M12 4.5v15m7.5-7.5h-15';
        $documentChartIconPath = 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z';

        $accountIcon = [
            'operating' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0',
            'savings' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
            'projects' => 'M21 7.5 12 2.25 3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
            'personal' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z',
        ];

        $accountAccent = [
            'operating' => ['bar' => 'bg-gold-400', 'chip' => 'bg-gold-500/15 text-gold-300'],
            'savings' => ['bar' => 'bg-green-400', 'chip' => 'bg-green-500/15 text-green-300'],
            'projects' => ['bar' => 'bg-blue-400', 'chip' => 'bg-blue-500/15 text-blue-300'],
            'personal' => ['bar' => 'bg-purple-400', 'chip' => 'bg-purple-500/15 text-purple-300'],
        ];

        $periodOptions = [
            'week' => __('This Week'),
            'month' => __('This Month'),
            'year' => __('This Year'),
            'all' => __('All Time'),
        ];

        $availablePercent = $totals['allocated'] > 0 ? round($totals['available'] / $totals['allocated'] * 100) : 0;
        $ringRadius = 52;
        $ringCircumference = 2 * M_PI * $ringRadius;
        $ringAvailableDash = $ringCircumference * max(0, min(100, $availablePercent)) / 100;

        $isDirector = auth()->user()->isDirector();

        $quickActions = array_filter([
            $isDirector ? ['label' => 'Add Allocation', 'href' => route('smart-finance.settings.edit'), 'icon' => $plusIconPath] : null,
            $isDirector ? ['label' => 'Transfer Between Accounts', 'href' => route('smart-finance.transfer.create'), 'icon' => $transferIconPath] : null,
            ['label' => 'Record Expense', 'href' => route('expenses.create'), 'icon' => $walletIconPath],
            ['label' => 'View Reports', 'href' => $isDirector ? route('financial-statements.index') : route('expenses.index'), 'icon' => $documentChartIconPath],
        ]);
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status') === 'settings-updated')
                <p class="text-sm font-medium text-green-600">{{ __('Allocation percentages updated.') }}</p>
            @elseif (session('status') === 'transfer-recorded')
                <p class="text-sm font-medium text-green-600">{{ __('Transfer recorded.') }}</p>
            @endif

            {{-- Hero banner --}}
            <div class="relative overflow-hidden rounded-xl bg-navy p-6 sm:p-8">
                <div class="relative flex flex-wrap items-start justify-between gap-6">
                    <div class="min-w-0">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">{{ __('Smart Finance') }}</h1>
                        <p class="mt-1 text-sm sm:text-base text-navy-200">{{ __('Auto-allocation') }} • {{ __('Expense Control') }} • {{ __('Growth') }}</p>
                        <div class="mt-3 h-1 w-16 rounded-full bg-gold-400"></div>

                        @if ($isDirector)
                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="{{ route('smart-finance.transfer.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy hover:bg-gold-400 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $transferIconPath }}" /></svg>
                                    {{ __('Transfer Funds') }}
                                </a>
                                <a href="{{ route('smart-finance.settings.edit') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/25 px-5 py-2.5 text-sm font-bold text-white hover:bg-white/5 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cogIconPath }}" /></svg>
                                    {{ __('Allocation Settings') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="hidden sm:block shrink-0 opacity-90" aria-hidden="true">
                        <svg width="150" height="120" viewBox="0 0 150 120" fill="none">
                            <path d="M110 20 145 20M127.5 5v30" stroke="#C9A66B" stroke-width="3" stroke-linecap="round" />
                            <path d="M110 20 L140 8" stroke="#C9A66B" stroke-width="2.5" stroke-linecap="round" />
                            <g stroke="#C9A66B" stroke-width="2" stroke-linejoin="round">
                                <rect x="25" y="55" width="12" height="7" rx="3.5" fill="#C9A66B" fill-opacity="0.25" />
                                <rect x="25" y="46" width="12" height="7" rx="3.5" fill="#C9A66B" fill-opacity="0.35" />
                                <rect x="25" y="37" width="12" height="7" rx="3.5" fill="#C9A66B" fill-opacity="0.45" />
                                <ellipse cx="31" cy="37" rx="6" ry="3" fill="#C9A66B" fill-opacity="0.6" />
                            </g>
                            <g stroke="#C9A66B" stroke-width="2" stroke-linejoin="round">
                                <rect x="4" y="63" width="12" height="7" rx="3.5" fill="#C9A66B" fill-opacity="0.25" />
                                <rect x="4" y="54" width="12" height="7" rx="3.5" fill="#C9A66B" fill-opacity="0.35" />
                                <ellipse cx="10" cy="54" rx="6" ry="3" fill="#C9A66B" fill-opacity="0.6" />
                            </g>
                            <rect x="55" y="35" width="52" height="42" rx="6" stroke="#C9A66B" stroke-width="2.5" fill="#0B1E3D" />
                            <rect x="61" y="42" width="40" height="10" rx="2" stroke="#C9A66B" stroke-width="2" />
                            <g fill="#C9A66B">
                                <circle cx="66" cy="60" r="2.4" /><circle cx="75" cy="60" r="2.4" /><circle cx="84" cy="60" r="2.4" /><circle cx="93" cy="60" r="2.4" />
                                <circle cx="66" cy="68" r="2.4" /><circle cx="75" cy="68" r="2.4" /><circle cx="84" cy="68" r="2.4" /><circle cx="93" cy="68" r="2.4" />
                            </g>
                        </svg>
                    </div>
                </div>
            </div>

            @if (! $currentSetting)
                <div class="rounded-xl ring-1 ring-gold-300 bg-gold-50 p-5">
                    <p class="text-sm font-semibold text-gold-800">{{ __('Smart Finance is not set up yet.') }}</p>
                    <p class="text-sm text-gold-700 mt-1">{{ __('No allocation percentages have been configured, so nothing is being split yet - every balance below reads zero.') }}</p>
                    @if ($isDirector)
                        <a href="{{ route('smart-finance.settings.edit') }}" class="mt-2 inline-block text-sm font-semibold text-gold-800 hover:underline">{{ __('Set up allocation percentages') }}</a>
                    @endif
                </div>
            @endif

            {{-- Total Allocated Funds summary --}}
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50 text-gold-600">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">{{ __('Total Allocated Funds') }}</p>
                            <p class="text-3xl font-extrabold text-gray-900">₦{{ number_format($totals['allocated'], 2) }}</p>
                            <div class="mt-3 flex items-center gap-4 text-sm">
                                <span class="flex items-center gap-1.5 text-red-600 font-semibold">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
                                    {{ __('Total Spent') }} ₦{{ number_format($totals['spent'], 2) }}
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="flex items-center gap-1.5 text-green-600 font-semibold">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8" /></svg>
                                    {{ __('Total Available') }} ₦{{ number_format($totals['available'], 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0" aria-hidden="true">
                        <svg width="130" height="130" viewBox="0 0 130 130">
                            <circle cx="65" cy="65" r="{{ $ringRadius }}" fill="none" stroke="#16A34A" stroke-width="16" />
                            <circle cx="65" cy="65" r="{{ $ringRadius }}" fill="none" stroke="#D9A94D" stroke-width="16" stroke-linecap="round"
                                stroke-dasharray="{{ $ringAvailableDash }} {{ $ringCircumference }}" transform="rotate(-90 65 65)" />
                            <text x="65" y="61" text-anchor="middle" font-size="22" font-weight="800" fill="#0B1E3D" font-family="inherit">{{ $availablePercent }}%</text>
                            <text x="65" y="80" text-anchor="middle" font-size="11" fill="#6B7280" font-family="inherit">{{ __('Available') }}</text>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Allocation Accounts --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="h-5 w-5 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5 12 2.25 3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                        {{ __('Allocation Accounts') }}
                    </h3>

                    <div class="relative inline-block" x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50 transition">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            {{ $periodOptions[$period] }}
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chevronDownIconPath }}" /></svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 z-20 mt-2 w-40 rounded-lg bg-white shadow-lg ring-1 ring-gray-200 py-1">
                            @foreach ($periodOptions as $value => $label)
                                <a href="{{ route('smart-finance.index', ['period' => $value]) }}" class="block px-3 py-1.5 text-sm font-semibold {{ $period === $value ? 'text-gold-700 bg-gold-50' : 'text-gray-700 hover:bg-gray-50' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach (\App\Models\Expense::ACCOUNTS as $key => $label)
                        @php
                            $activity = $periodActivity[$key];
                            $usedPercent = $activity['allocated'] > 0 ? round(max(0, $activity['spent']) / $activity['allocated'] * 100) : 0;
                            $accent = $accountAccent[$key];
                        @endphp
                        <a href="{{ route('smart-finance.show', $key) }}" class="block rounded-xl bg-navy p-5 hover:brightness-110 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon[$key] }}" /></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-white truncate">{{ __($label) }}</p>
                                        <p class="text-xl font-extrabold text-white whitespace-nowrap">₦{{ number_format($balances[$key]['available'], 2) }}</p>
                                    </div>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-navy-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </div>

                            <div class="mt-4 flex items-center justify-between text-xs text-navy-200">
                                <span class="flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659a3 3 0 0 0 3.642 0l.879-.659M12 6a3 3 0 0 0-3 3c0 1.657 1.5 2.25 3 3s3 1.343 3 3a3 3 0 0 1-3 3m0-12c1.11 0 2.08.402 2.599 1" /></svg>
                                    {{ __('Allocated') }}: ₦{{ number_format($activity['allocated'], 2) }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
                                    {{ __('Spent') }}: ₦{{ number_format($activity['spent'], 2) }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-center gap-3">
                                <div class="h-2 flex-1 rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full rounded-full {{ $accent['bar'] }}" style="width: {{ min(100, $usedPercent) }}%"></div>
                                </div>
                                <span class="shrink-0 rounded-full {{ $accent['chip'] }} px-2 py-0.5 text-[11px] font-bold">{{ $usedPercent }}% {{ __('Used') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($currentSetting)
                    <p class="mt-4 text-xs text-gray-400">
                        {{ __('Current split') }}: {{ __('Operating') }} {{ rtrim(rtrim(number_format($currentSetting->operating_percentage, 2), '0'), '.') }}%,
                        {{ __('Savings') }} {{ rtrim(rtrim(number_format($currentSetting->savings_percentage, 2), '0'), '.') }}%,
                        {{ __('Projects') }} {{ rtrim(rtrim(number_format($currentSetting->projects_percentage, 2), '0'), '.') }}%,
                        {{ __('Personal') }} {{ rtrim(rtrim(number_format($currentSetting->personal_percentage, 2), '0'), '.') }}%
                        ({{ __('effective since') }} {{ $currentSetting->effective_from->format('M j, Y') }})
                    </p>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="rounded-xl bg-navy p-5 sm:p-6">
                <p class="flex items-center gap-2 text-sm font-bold text-gold-400 mb-4">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.983 1.904a.75.75 0 0 1 .742.648l1.136 7.95h5.139a.75.75 0 0 1 .59 1.212l-8.25 10.5a.75.75 0 0 1-1.332-.56l1.136-7.951H6.005a.75.75 0 0 1-.59-1.212l8.25-10.5a.75.75 0 0 1 .318-.087Z" /></svg>
                    {{ __('Quick Actions') }}
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach ($quickActions as $action)
                        <a href="{{ $action['href'] }}" class="flex flex-col items-center gap-2 rounded-lg ring-1 ring-gold-400/30 p-4 text-center hover:bg-white/5 transition">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gold-500/15 text-gold-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}" /></svg>
                            </span>
                            <span class="text-xs font-semibold leading-tight text-white">{{ __($action['label']) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
