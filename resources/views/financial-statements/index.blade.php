<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Financial Statements') }}
        </h2>
    </x-slot>

    @php
        $documentIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $chevronDownIconPath = 'm19.5 8.25-7.5 7.5-7.5-7.5';
        $spreadsheetIconPath = 'M9 12h6m-6 3h6m-6 3h6M6 21h12a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 18 4.5h-7.5L6 9v9.75A2.25 2.25 0 0 0 8.25 21H6Z';
        $pdfIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L13.5 15.75m0 0-2.25 2.25M13.5 15.75l2.25 2.25M13.5 15.75l-2.25-2.25M9.75 5.25v-.375A1.125 1.125 0 0 1 10.875 3.75h.375c1.5 0 2.812.86 3.444 2.115M9.75 5.25v2.625a1.125 1.125 0 0 1-1.125 1.125h-.375m0 0h-1.5A2.625 2.625 0 0 0 4.125 11.625v9.75c0 .621.504 1.125 1.125 1.125h11.25c.621 0 1.125-.504 1.125-1.125v-2.625';
        $bookIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
        $printerIconPath = 'M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z';
        $coinsIconPath = 'M15 8.25a3 3 0 0 1-3 3m0 0a3 3 0 0 1-3-3m3 3v4.5m0-4.5a3 3 0 0 0-3 3m3-3a3 3 0 0 1 3 3m-9 3.75h12a2.25 2.25 0 0 0 2.25-2.25V8.25A2.25 2.25 0 0 0 18 6H6a2.25 2.25 0 0 0-2.25 2.25v5.25A2.25 2.25 0 0 0 6 15.75Zm12 3.75H6a3 3 0 0 1-3-3V8.25a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v8.25a3 3 0 0 1-3 3Z';
        $trendUpIconPath = 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941';
        $scaleIconPath = 'M12 3v17.25m0-17.25c-1.472 0-2.882.265-4.185.75M12 3c1.472 0 2.882.265 4.185.75M18.75 20.25a48.474 48.474 0 0 0-13.5 0M12 20.25a2.25 2.25 0 0 1-2.25-2.25M12 20.25a2.25 2.25 0 0 0 2.25-2.25M7.5 5.625 3.375 15h8.25L7.5 5.625Zm9 0L12.375 15h8.25l-4.125-9.375Z';
        $chartBarIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
        $idCardIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
        $bankIconPath = 'M8.25 21v-7.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 .75.75V21M3 9l9-6 9 6m-18 0v10.5A1.5 1.5 0 0 0 4.5 21h15a1.5 1.5 0 0 0 1.5-1.5V9M3 9l1.5-1M21 9l-1.5-1';
        $stackIconPath = 'M21 7.5l-9-5.25L3 7.5m18 0-9 5.25M21 7.5v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9.75v9.75';
        $checkCircleIconPath = 'm4.5 12.75 6 6 9-13.5';
        $shoppingBagIconPath = 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.06.435 1.119 1.007Z';
        $boltIconPath = 'M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z';
        $giftIconPath = 'M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H4.5a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21M3.375 7.5h17.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 0 1 2.25 10.875v-2.25C2.25 8.004 2.754 7.5 3.375 7.5Z';
        $lightBulbIconPath = 'M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18';
        $homeIconPath = 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25';
        $vehicleIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12';
        $banknoteIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
        $heartIconPath = 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z';

        $categoryIconByLabel = collect(\App\Models\Expense::categoryLabels())->mapWithKeys(fn ($label, $key) => [$label => match (true) {
            in_array($key, ['fuel_and_diesel', 'generator_fuel'], true) => $boltIconPath,
            in_array($key, ['staff_medical_assistance'], true) => $heartIconPath,
            in_array($key, ['donations_and_goodwill'], true) => $giftIconPath,
            in_array($key, ['office_rent', 'parking_space_rent', 'property_maintenance', 'building_repairs', 'painting', 'furniture_repairs', 'security_infrastructure'], true) => $homeIconPath,
            in_array($key, ['electricity_bills', 'electricity', 'water_bills', 'water_supply', 'internet_subscription', 'internet_services', 'office_repairs_and_maintenance', 'generator_maintenance', 'plumbing', 'electrical_installation'], true) => $lightBulbIconPath,
            in_array($key, ['staff_salaries', 'loan_interest', 'bank_charges', 'pos_transaction_charges', 'payment_gateway_charges', 'transfer_fees', 'account_maintenance_charges', 'frsc_related_expenses', 'statutory_charges'], true) => $banknoteIconPath,
            in_array($key, ['investment_return'], true) => $trendUpIconPath,
            str_starts_with($key, 'vehicle_') || in_array($key, ['engine_oil_and_lubricants', 'vehicle_servicing', 'tyre_purchase_and_replacement', 'tyre_repairs_and_vulcanizing', 'battery_purchase_and_replacement', 'brake_system_repairs', 'suspension_and_steering_repairs', 'engine_repairs', 'electrical_repairs', 'air_conditioning_repairs', 'car_washing_and_detailing', 'insurance', 'roadside_repairs_and_towing'], true) => $vehicleIconPath,
            default => $shoppingBagIconPath,
        }])->all();

        $accountIcon = fn (string $account) => match ($account) {
            \App\Services\GeneralLedgerService::INCOME_ACCOUNT => $idCardIconPath,
            \App\Services\GeneralLedgerService::CASH_ACCOUNT => $bankIconPath,
            \App\Services\GeneralLedgerService::PASS_THROUGH_LIABILITY_ACCOUNT => $documentIconPath,
            default => match (true) {
                str_starts_with($account, \App\Services\GeneralLedgerService::RETAINED_EARNINGS_ACCOUNT) => $stackIconPath,
                str_starts_with($account, 'Net Income') => $trendUpIconPath,
                default => $categoryIconByLabel[$account] ?? $shoppingBagIconPath,
            },
        };
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Income Statement & Balance Sheet') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Built directly from the General Ledger — revenue, expenses, and the school\'s financial position for the year.') }}</p>
                    </div>
                </div>

                <div class="relative inline-block" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-bold text-gray-800 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                        {{ $year }}
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chevronDownIconPath }}" /></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 z-20 mt-2 w-32 rounded-lg bg-white shadow-lg ring-1 ring-gray-200 py-1">
                        @foreach (range(now()->year + 1, now()->year - 5) as $selectableYear)
                            <a href="{{ route('financial-statements.index', ['year' => $selectableYear]) }}" class="block px-3 py-1.5 text-sm font-semibold {{ $selectableYear === $year ? 'text-gold-700 bg-gold-50' : 'text-gray-700 hover:bg-gray-50' }}">{{ $selectableYear }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 print:hidden">
                <a href="{{ route('financial-statements.export', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $spreadsheetIconPath }}" /></svg>
                    {{ __('Export CSV') }}
                </a>
                <a href="{{ route('financial-statements.export-pdf', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $pdfIconPath }}" /></svg>
                    {{ __('Download PDF') }}
                </a>
                <a href="{{ route('general-ledger.index', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $bookIconPath }}" /></svg>
                    {{ __('General Ledger') }}
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $printerIconPath }}" /></svg>
                    {{ __('Print') }}
                </button>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl bg-navy p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $coinsIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-sm text-gray-300">{{ __('Total Revenue') }}</p>
                    <p class="text-xl font-extrabold text-white">₦{{ number_format($incomeStatement['total_revenue'], 2) }}</p>
                </div>
                <div class="rounded-xl bg-red-50 ring-1 ring-red-100 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $trendUpIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-sm text-red-700/70">{{ __('Total Expenses') }}</p>
                    <p class="text-xl font-extrabold text-red-700">₦{{ number_format($incomeStatement['total_expenses'], 2) }}</p>
                </div>
                <div class="rounded-xl bg-green-50 ring-1 ring-green-100 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $scaleIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-sm text-green-700/70">{{ __('Net Income') }}</p>
                    <p class="text-xl font-extrabold text-green-700">₦{{ number_format($incomeStatement['net_income'], 2) }}</p>
                </div>
                <div class="rounded-xl bg-blue-50 ring-1 ring-blue-100 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                    </span>
                    <p class="mt-3 text-sm text-blue-700/70">{{ __('Total Assets') }}</p>
                    <p class="text-xl font-extrabold text-blue-700">₦{{ number_format($balanceSheet['total_assets'], 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="relative overflow-hidden bg-navy px-6 py-4">
                        <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-3 w-full text-gold-500/60" viewBox="0 0 400 12" preserveAspectRatio="none"><path fill="currentColor" d="M0 6c50 6 100 6 150 0s100-6 150 0 100 6 100 6V12H0Z" /></svg>
                        <div class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                            <h3 class="text-base font-bold text-white">{{ __('Income Statement — :year', ['year' => $year]) }}</h3>
                        </div>
                    </div>

                    <div class="p-6">
                        <p class="rounded-lg bg-gold-100 px-3 py-1.5 text-xs font-bold text-navy uppercase tracking-wider mb-2">{{ __('Revenue') }}</p>
                        <div class="divide-y divide-gray-100 mb-2">
                            @forelse ($incomeStatement['revenue'] as $account => $amount)
                                <div class="flex items-center justify-between gap-3 py-2">
                                    <span class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon($account) }}" /></svg>
                                        {{ $account }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 whitespace-nowrap">₦{{ number_format($amount, 2) }}</span>
                                </div>
                            @empty
                                <p class="py-2 text-sm text-gray-500">{{ __('No revenue recorded.') }}</p>
                            @endforelse
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-gold-50 px-3 py-2 mb-6">
                            <span class="text-sm font-bold text-navy">{{ __('Total Revenue') }}</span>
                            <span class="text-sm font-extrabold text-navy">₦{{ number_format($incomeStatement['total_revenue'], 2) }}</span>
                        </div>

                        <p class="rounded-lg bg-gold-100 px-3 py-1.5 text-xs font-bold text-navy uppercase tracking-wider mb-2">{{ __('Expenses') }}</p>
                        <div class="divide-y divide-gray-100 mb-2">
                            @forelse ($incomeStatement['expenses'] as $account => $amount)
                                <div class="flex items-center justify-between gap-3 py-2">
                                    <span class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon($account) }}" /></svg>
                                        {{ $account }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 whitespace-nowrap">₦{{ number_format($amount, 2) }}</span>
                                </div>
                            @empty
                                <p class="py-2 text-sm text-gray-500">{{ __('No expenses recorded.') }}</p>
                            @endforelse
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-gold-50 px-3 py-2 mb-6">
                            <span class="text-sm font-bold text-navy">{{ __('Total Expenses') }}</span>
                            <span class="text-sm font-extrabold text-navy">₦{{ number_format($incomeStatement['total_expenses'], 2) }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 bg-navy px-6 py-4">
                        <span class="flex items-center gap-2 text-sm font-bold text-white">
                            <svg class="h-4 w-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                            {{ __('Net Income (Profit) for :year', ['year' => $year]) }}
                        </span>
                        <span class="rounded-lg bg-gold-500 px-4 py-1.5 text-sm font-extrabold text-navy">₦{{ number_format($incomeStatement['net_income'], 2) }}</span>
                    </div>
                </div>

                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="relative overflow-hidden bg-navy px-6 py-4">
                        <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-3 w-full text-gold-500/60" viewBox="0 0 400 12" preserveAspectRatio="none"><path fill="currentColor" d="M0 6c50 6 100 6 150 0s100-6 150 0 100 6 100 6V12H0Z" /></svg>
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $scaleIconPath }}" /></svg>
                                <h3 class="text-base font-bold text-white">{{ __('Balance Sheet — As of :date', ['date' => $asOfDate]) }}</h3>
                            </div>
                            <x-badge :color="$balanceSheet['balanced'] ? 'green' : 'red'">
                                {{ $balanceSheet['balanced'] ? __('Balanced') : __('Out of Balance') }}
                            </x-badge>
                        </div>
                    </div>

                    <div class="p-6">
                        <p class="rounded-lg bg-gold-100 px-3 py-1.5 text-xs font-bold text-navy uppercase tracking-wider mb-2">{{ __('Assets') }}</p>
                        <div class="divide-y divide-gray-100 mb-2">
                            @foreach ($balanceSheet['assets'] as $account => $amount)
                                <div class="flex items-center justify-between gap-3 py-2">
                                    <span class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon($account) }}" /></svg>
                                        {{ $account }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 whitespace-nowrap">₦{{ number_format($amount, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-gold-50 px-3 py-2 mb-6">
                            <span class="text-sm font-bold text-navy">{{ __('Total Assets') }}</span>
                            <span class="text-sm font-extrabold text-navy">₦{{ number_format($balanceSheet['total_assets'], 2) }}</span>
                        </div>

                        <p class="rounded-lg bg-gold-100 px-3 py-1.5 text-xs font-bold text-navy uppercase tracking-wider mb-2">{{ __('Liabilities') }}</p>
                        <div class="divide-y divide-gray-100 mb-2">
                            @forelse ($balanceSheet['liabilities'] as $account => $amount)
                                <div class="flex items-center justify-between gap-3 py-2">
                                    <span class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon($account) }}" /></svg>
                                        {{ $account }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 whitespace-nowrap">₦{{ number_format($amount, 2) }}</span>
                                </div>
                            @empty
                                <p class="py-2 text-sm text-gray-500">{{ __('None tracked.') }}</p>
                            @endforelse
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-gold-50 px-3 py-2 mb-6">
                            <span class="text-sm font-bold text-navy">{{ __('Total Liabilities') }}</span>
                            <span class="text-sm font-extrabold text-navy">₦{{ number_format($balanceSheet['total_liabilities'], 2) }}</span>
                        </div>

                        <p class="rounded-lg bg-gold-100 px-3 py-1.5 text-xs font-bold text-navy uppercase tracking-wider mb-2">{{ __('Equity') }}</p>
                        <div class="divide-y divide-gray-100 mb-2">
                            @foreach ($balanceSheet['equity'] as $account => $amount)
                                <div class="flex items-center justify-between gap-3 py-2">
                                    <span class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $accountIcon($account) }}" /></svg>
                                        {{ $account }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 whitespace-nowrap">₦{{ number_format($amount, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-gold-50 px-3 py-2 mb-6">
                            <span class="text-sm font-bold text-navy">{{ __('Total Equity') }}</span>
                            <span class="text-sm font-extrabold text-navy">₦{{ number_format($balanceSheet['total_equity'], 2) }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 bg-navy px-6 py-4">
                        <span class="flex items-center gap-2 text-sm font-bold text-white">
                            <svg class="h-4 w-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $scaleIconPath }}" /></svg>
                            {{ __('Liabilities + Equity') }}
                        </span>
                        <span class="rounded-lg bg-gold-500 px-4 py-1.5 text-sm font-extrabold text-navy">₦{{ number_format($balanceSheet['total_liabilities'] + $balanceSheet['total_equity'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
