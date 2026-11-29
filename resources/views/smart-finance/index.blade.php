<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Smart Finance') }}
        </h2>
    </x-slot>

    @php
        $walletIconPath = 'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75V9';
        $cogIconPath = 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
        $transferIconPath = 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5';

        $accountIcon = [
            'operating' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
            'savings' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z',
            'projects' => 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z',
            'personal' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z',
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative overflow-hidden bg-navy p-6 sm:p-8">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-500/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>

                    <div class="relative flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                            </span>
                            <div>
                                <h3 class="text-xl font-bold text-white">{{ __('Smart Finance') }}</h3>
                                <p class="text-sm text-gray-400">{{ __('Every confirmed payment, automatically split across four accounts') }}</p>
                            </div>
                        </div>
                        @if (auth()->user()->isDirector())
                            <div class="flex items-center gap-2">
                                <a href="{{ route('smart-finance.transfer.create') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $transferIconPath }}" /></svg>
                                    {{ __('Transfer') }}
                                </a>
                                <a href="{{ route('smart-finance.settings.edit') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cogIconPath }}" /></svg>
                                    {{ __('Allocation Settings') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                @if (session('status') === 'settings-updated')
                    <p class="px-8 pt-6 text-sm font-medium text-green-600">{{ __('Allocation percentages updated.') }}</p>
                @elseif (session('status') === 'transfer-recorded')
                    <p class="px-8 pt-6 text-sm font-medium text-green-600">{{ __('Transfer recorded.') }}</p>
                @endif

                <div class="p-6 sm:p-8">
                    @if (! $currentSetting)
                        <div class="rounded-xl ring-1 ring-gold-300 bg-gold-50 p-5 mb-6">
                            <p class="text-sm font-semibold text-gold-800">{{ __('Smart Finance is not set up yet.') }}</p>
                            <p class="text-sm text-gold-700 mt-1">{{ __('No allocation percentages have been configured, so nothing is being split yet - every balance below reads zero.') }}</p>
                            @if (auth()->user()->isDirector())
                                <a href="{{ route('smart-finance.settings.edit') }}" class="mt-2 inline-block text-sm font-semibold text-gold-800 hover:underline">{{ __('Set up allocation percentages') }}</a>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        @foreach (\App\Models\Expense::ACCOUNTS as $key => $label)
                            <a href="{{ route('smart-finance.show', $key) }}" class="block rounded-xl ring-1 ring-gray-200 p-5 hover:ring-gold-300 hover:bg-gold-50/40 transition">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-50 text-gold-500">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon[$key] }}" /></svg>
                                </span>
                                <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __($label) }}</p>
                                <p class="text-2xl font-extrabold text-gray-900 mt-1">₦{{ number_format($balances[$key]['available'], 2) }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ __('available') }}</p>
                                <div class="mt-3 pt-3 border-t border-gray-100 flex justify-between text-xs text-gray-500">
                                    <span>{{ __('Allocated') }} ₦{{ number_format($balances[$key]['allocated'], 2) }}</span>
                                    <span>{{ __('Spent') }} ₦{{ number_format($balances[$key]['spent'], 2) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="rounded-xl ring-1 ring-gray-200 p-5">
                        <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">{{ __('Overall Position') }}</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Total Allocated') }}</p>
                                <p class="text-lg font-bold text-gray-900">₦{{ number_format($totals['allocated'], 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Total Spent') }}</p>
                                <p class="text-lg font-bold text-gray-900">₦{{ number_format($totals['spent'], 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Total Available') }}</p>
                                <p class="text-lg font-bold text-green-600">₦{{ number_format($totals['available'], 2) }}</p>
                            </div>
                        </div>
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
            </div>
        </div>
    </div>
</x-app-layout>
