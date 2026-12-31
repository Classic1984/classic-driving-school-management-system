<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('General Ledger') }}
        </h2>
    </x-slot>

    @php
        $chartBarIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
        $printerIconPath = 'M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.055 48.055 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z';
        $downloadIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
        $pdfIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L13.5 15.75m0 0-2.25 2.25M13.5 15.75l2.25 2.25M13.5 15.75l-2.25-2.25M9.75 5.25v-.375A1.125 1.125 0 0 1 10.875 3.75h.375c1.5 0 2.812.86 3.444 2.115M9.75 5.25v2.625a1.125 1.125 0 0 1-1.125 1.125h-.375m0 0h-1.5A2.625 2.625 0 0 0 4.125 11.625v9.75c0 .621.504 1.125 1.125 1.125h11.25c.621 0 1.125-.504 1.125-1.125v-2.625';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative overflow-hidden bg-gradient-to-r from-navy-900 via-navy-800 to-navy p-6 sm:p-8">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-500/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>

                    <div class="relative flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                            </span>
                            <div>
                                <h3 class="text-xl font-bold text-white">{{ __('General Ledger') }}</h3>
                                <p class="text-sm text-gray-400">{{ __('Every paid payment and paid expense, as a balanced double-entry record') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 print:hidden">
                            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-4 py-2 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $printerIconPath }}" /></svg>
                                {{ __('Print') }}
                            </button>
                            <a href="{{ route('general-ledger.export', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-green-400/30 bg-green-500/10 px-4 py-2 text-sm font-semibold text-green-400 hover:bg-green-500/20 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $downloadIconPath }}" /></svg>
                                {{ __('Export CSV') }}
                            </a>
                            <a href="{{ route('general-ledger.export-pdf', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-red-400/30 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-500/20 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $pdfIconPath }}" /></svg>
                                {{ __('Download PDF') }}
                            </a>
                        </div>
                    </div>

                    <div class="relative mt-5 h-1 w-40 rounded-full bg-gradient-to-r from-gold-500 to-navy-400/40"></div>

                    <div class="relative mt-5 flex flex-wrap items-center gap-3 print:hidden">
                        <form method="get" action="{{ route('general-ledger.index') }}">
                            <select name="year" class="rounded-lg border-0 bg-white/10 text-sm font-semibold text-white ring-1 ring-white/15 focus:ring-gold-400" onchange="this.form.submit()">
                                @foreach (range(now()->year, now()->year - 5) as $selectableYear)
                                    <option class="text-gray-900" value="{{ $selectableYear }}" @selected($selectableYear === $year)>{{ $selectableYear }}</option>
                                @endforeach
                            </select>
                        </form>
                        <a href="{{ route('finance.summary', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-3 py-1.5 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">{{ __('Finance Summary') }}</a>
                        <a href="{{ route('payment-reports.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-3 py-1.5 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">{{ __('Financial Reports') }}</a>
                        <a href="{{ route('financial-statements.index', ['year' => $year]) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-white/15 bg-white/5 px-3 py-1.5 text-sm font-semibold text-gray-200 hover:bg-white/10 transition">{{ __('Financial Statements') }}</a>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">{{ __('Trial Balance') }}</h3>
                    <x-badge :color="$trialBalance['balanced'] ? 'green' : 'red'">
                        {{ $trialBalance['balanced'] ? __('Balanced') : __('Out of Balance') }}
                    </x-badge>
                </div>

                <div class="sm:hidden space-y-3">
                    @forelse ($trialBalance['accounts'] as $account => $amounts)
                        <div class="rounded-xl ring-1 ring-gray-200 p-4">
                            <p class="text-sm font-semibold text-gray-800">{{ $account }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Debit') }}</p>
                                    <p class="text-gray-700">{{ $amounts['debit'] > 0 ? '₦'.number_format($amounts['debit'], 2) : '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Credit') }}</p>
                                    <p class="text-gray-700">{{ $amounts['credit'] > 0 ? '₦'.number_format($amounts['credit'], 2) : '—' }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-500">{{ __('No paid payments or expenses recorded for :year.', ['year' => $year]) }}</p>
                    @endforelse
                    @if ($trialBalance['accounts']->isNotEmpty())
                        <div class="rounded-xl bg-gold-50 p-4 font-bold">
                            <p class="text-sm text-gray-900">{{ __('Total') }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <p class="text-gray-900">₦{{ number_format($trialBalance['total_debit'], 2) }}</p>
                                <p class="text-gray-900">₦{{ number_format($trialBalance['total_credit'], 2) }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                <th class="px-4 py-3">{{ __('Account') }}</th>
                                <th class="px-4 py-3 text-right">{{ __('Debit') }}</th>
                                <th class="px-4 py-3 text-right">{{ __('Credit') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($trialBalance['accounts'] as $account => $amounts)
                                <tr>
                                    <td class="px-4 py-2 text-gray-900">{{ $account }}</td>
                                    <td class="px-4 py-2 text-right text-gray-700">{{ $amounts['debit'] > 0 ? '₦'.number_format($amounts['debit'], 2) : '—' }}</td>
                                    <td class="px-4 py-2 text-right text-gray-700">{{ $amounts['credit'] > 0 ? '₦'.number_format($amounts['credit'], 2) : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">{{ __('No paid payments or expenses recorded for :year.', ['year' => $year]) }}</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="font-bold border-t-2 border-gray-300">
                                <td class="px-4 py-2 text-gray-900">{{ __('Total') }}</td>
                                <td class="px-4 py-2 text-right text-gray-900">₦{{ number_format($trialBalance['total_debit'], 2) }}</td>
                                <td class="px-4 py-2 text-right text-gray-900">₦{{ number_format($trialBalance['total_credit'], 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">{{ __('Ledger Entries') }}</h3>

                <div class="sm:hidden space-y-3">
                    @forelse ($entries as $entry)
                        <div class="rounded-xl ring-1 ring-gray-200 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-gray-800">{{ $entry['description'] }}</p>
                                <p class="text-sm font-bold text-gray-900 whitespace-nowrap">₦{{ number_format($entry['amount'], 2) }}</p>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">{{ $entry['date']->format('M j, Y') }} &middot; {{ $entry['reference'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Debit') }}</p>
                                    <p class="text-gray-700">{{ $entry['debit_account'] }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Credit') }}</p>
                                    <p class="text-gray-700">{{ $entry['credit_account'] }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-500">{{ __('No ledger entries for :year.', ['year' => $year]) }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                <th class="px-4 py-3">{{ __('Date') }}</th>
                                <th class="px-4 py-3">{{ __('Reference') }}</th>
                                <th class="px-4 py-3">{{ __('Description') }}</th>
                                <th class="px-4 py-3">{{ __('Debit') }}</th>
                                <th class="px-4 py-3">{{ __('Credit') }}</th>
                                <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($entries as $entry)
                                <tr>
                                    <td class="px-4 py-2 text-gray-700 whitespace-nowrap">{{ $entry['date']->format('M j, Y') }}</td>
                                    <td class="px-4 py-2 text-gray-700 whitespace-nowrap">{{ $entry['reference'] }}</td>
                                    <td class="px-4 py-2 text-gray-900">{{ $entry['description'] }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $entry['debit_account'] }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $entry['credit_account'] }}</td>
                                    <td class="px-4 py-2 text-right text-gray-900 font-semibold whitespace-nowrap">₦{{ number_format($entry['amount'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ __('No ledger entries for :year.', ['year' => $year]) }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $entries->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
