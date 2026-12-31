<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bank Reconciliation') }}
        </h2>
    </x-slot>

    @php
        $bankIconPath = 'M8.25 21v-7.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 .75.75V21M3 9l9-6 9 6m-18 0v10.5A1.5 1.5 0 0 0 4.5 21h15a1.5 1.5 0 0 0 1.5-1.5V9M3 9l1.5-1M21 9l-1.5-1';
        $plusIconPath = 'M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $listIconPath = 'M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z';
    @endphp

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                    <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $bankIconPath }}" /></svg>
                </span>
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Bank Reconciliation') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Match the bank statement against the school\'s own recorded payments and expenses for a period') }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plusIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Start a New Reconciliation') }}</h3>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('bank-reconciliation.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                        @csrf
                        <div>
                            <label for="period_start" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ __('Period Start') }}</label>
                            <input type="date" name="period_start" id="period_start" required class="w-full rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="period_end" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ __('Period End') }}</label>
                            <input type="date" name="period_end" id="period_end" required class="w-full rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="opening_balance" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ __('Opening Balance (optional)') }}</label>
                            <input type="number" step="0.01" name="opening_balance" id="opening_balance" class="w-full rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="closing_balance" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ __('Closing Balance (optional)') }}</label>
                            <input type="number" step="0.01" name="closing_balance" id="closing_balance" class="w-full rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div class="sm:col-span-4">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-5 py-2.5 text-sm font-bold text-navy transition">{{ __('Start Reconciliation') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $listIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Reconciliations') }}</h3>
                </div>

                <div class="p-6">
                    <div class="sm:hidden space-y-3">
                        @forelse ($reconciliations as $reconciliation)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-gray-800">{{ $reconciliation->period_start->format('M j') }} – {{ $reconciliation->period_end->format('M j, Y') }}</p>
                                    <x-badge :color="$reconciliation->isCompleted() ? 'green' : 'amber'" class="capitalize">{{ str_replace('_', ' ', $reconciliation->status) }}</x-badge>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">{{ trans_choice('{0} :count lines|{1} :count line|[2,*] :count lines', $reconciliation->lines_count, ['count' => $reconciliation->lines_count]) }}</p>
                                <div class="mt-2 border-t border-gray-100 pt-2">
                                    <a href="{{ route('bank-reconciliation.show', $reconciliation) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Open') }}</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('No reconciliations yet.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Period') }}</th>
                                    <th class="px-4 py-3">{{ __('Status') }}</th>
                                    <th class="px-4 py-3">{{ __('Lines') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($reconciliations as $reconciliation)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 font-semibold whitespace-nowrap">{{ $reconciliation->period_start->format('M j') }} – {{ $reconciliation->period_end->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm"><x-badge :color="$reconciliation->isCompleted() ? 'green' : 'amber'" class="capitalize">{{ str_replace('_', ' ', $reconciliation->status) }}</x-badge></td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $reconciliation->lines_count }}</td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            <a href="{{ route('bank-reconciliation.show', $reconciliation) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Open') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('No reconciliations yet.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
