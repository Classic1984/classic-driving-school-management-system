<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bank Reconciliation — :start – :end', ['start' => $bankReconciliation->period_start->format('M j'), 'end' => $bankReconciliation->period_end->format('M j, Y')]) }}
        </h2>
    </x-slot>

    @php
        $bankIconPath = 'M8.25 21v-7.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 .75.75V21M3 9l9-6 9 6m-18 0v10.5A1.5 1.5 0 0 0 4.5 21h15a1.5 1.5 0 0 0 1.5-1.5V9M3 9l1.5-1M21 9l-1.5-1';
        $uploadIconPath = 'M7.5 7.5h-.75A2.25 2.25 0 0 0 4.5 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-7.5a2.25 2.25 0 0 0-2.25-2.25h-.75m-6-3 3-3m0 0 3 3m-3-3v11.25';
        $linesIconPath = 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5';
        $booksIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
        $arrowLeftIconPath = 'M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18';
        $statusMessages = [
            'reconciliation-started' => __('Reconciliation started.'),
            'line-added' => __('Line added.'),
            'line-matched' => __('Line matched.'),
            'line-unmatched' => __('Line unmatched.'),
            'line-ignored' => __('Line marked as ignored.'),
            'reconciliation-completed' => __('Reconciliation completed.'),
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg bg-green-50 ring-1 ring-green-200 text-green-800 px-4 py-3 text-sm">{{ $statusMessages[session('status')] ?? session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $bankIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $bankReconciliation->period_start->format('M j') }} – {{ $bankReconciliation->period_end->format('M j, Y') }}</h3>
                        <p class="text-sm text-gray-500 flex flex-wrap items-center gap-2">
                            <x-badge :color="$bankReconciliation->isCompleted() ? 'green' : 'amber'" class="capitalize">{{ str_replace('_', ' ', $bankReconciliation->status) }}</x-badge>
                            @if ($bankReconciliation->isCompleted())
                                {{ __('Completed by :name on :date', ['name' => $bankReconciliation->completedBy?->name ?? 'Unknown', 'date' => $bankReconciliation->completed_at->format('M j, Y g:i A')]) }}
                            @endif
                        </p>
                        @if ($bankReconciliation->opening_balance !== null || $bankReconciliation->closing_balance !== null)
                            <p class="text-sm text-gray-500 mt-1">
                                @if ($bankReconciliation->opening_balance !== null) {{ __('Opening: ₦:amount', ['amount' => number_format($bankReconciliation->opening_balance, 2)]) }} @endif
                                @if ($bankReconciliation->closing_balance !== null) &nbsp;·&nbsp; {{ __('Closing: ₦:amount', ['amount' => number_format($bankReconciliation->closing_balance, 2)]) }} @endif
                            </p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('bank-reconciliation.index') }}" class="inline-flex items-center gap-1.5 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowLeftIconPath }}" /></svg>
                    {{ __('Back to Reconciliations') }}
                </a>
            </div>

            @if ($bankReconciliation->status === 'in_progress')
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                        <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $uploadIconPath }}" /></svg>
                        <h3 class="text-base font-bold text-navy">{{ __('Add Bank Statement Lines') }}</h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500 mb-2">{{ __('Upload a CSV with columns: date, description, amount (amount signed — positive for money in, negative for money out).') }}</p>
                            <form method="POST" action="{{ route('bank-reconciliation.upload', $bankReconciliation) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <input type="file" name="statement" accept=".csv,.txt" required class="text-sm">
                                <button type="submit" class="inline-flex items-center rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">{{ __('Upload CSV') }}</button>
                            </form>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-2">{{ __('Or add one line by hand.') }}</p>
                            <form method="POST" action="{{ route('bank-reconciliation.lines.store', $bankReconciliation) }}" class="flex flex-wrap items-end gap-2">
                                @csrf
                                <input type="date" name="line_date" required class="rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                <input type="text" name="description" placeholder="{{ __('Description') }}" required class="rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                <input type="number" step="0.01" name="amount" placeholder="{{ __('Amount') }}" required class="w-28 rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                <button type="submit" class="inline-flex items-center rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">{{ __('Add') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $linesIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Bank Statement Lines') }}</h3>
                </div>

                <div class="p-6">
                    @php $lines = $bankReconciliation->lines->sortBy('line_date'); @endphp

                    <div class="sm:hidden space-y-3">
                        @forelse ($lines as $line)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-800 truncate">{{ $line->description }}</p>
                                        <p class="text-xs text-gray-500">{{ $line->line_date->format('M j, Y') }}</p>
                                    </div>
                                    <p class="shrink-0 font-semibold {{ $line->isInflow() ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($line->amount, 2) }}</p>
                                </div>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <x-badge :color="match($line->status) { 'matched' => 'green', 'ignored' => 'gray', default => 'amber' }" class="capitalize">{{ $line->status }}</x-badge>
                                    @if ($bankReconciliation->status === 'in_progress')
                                        <div>
                                            @if ($line->status === 'matched' || $line->status === 'ignored')
                                                <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ $line->status === 'matched' ? __('Unmatch') : __('Reconsider') }}</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('bank-reconciliation.lines.ignore', [$bankReconciliation, $line]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Ignore') }}</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                @if ($bankReconciliation->status === 'in_progress' && $line->status === 'unmatched')
                                    <details class="mt-2 border-t border-gray-100 pt-2">
                                        <summary class="cursor-pointer text-xs font-semibold text-gold-700 hover:text-gold-800">{{ __('Match…') }}</summary>
                                        <form method="POST" action="{{ route('bank-reconciliation.lines.match', [$bankReconciliation, $line]) }}" class="mt-2 flex flex-wrap items-center gap-2">
                                            @csrf
                                            <select name="source" required class="flex-1 min-w-[160px] rounded-lg ring-1 ring-gray-300 border-0 text-xs focus:border-gold-500 focus:ring-gold-500">
                                                <option value="">{{ __('Select…') }}</option>
                                                @foreach ($unmatchedMovements as $movement)
                                                    <option value="{{ $movement['source_type'] }}|{{ $movement['source_id'] }}">
                                                        {{ $movement['date']->format('M j') }} — {{ $movement['description'] }} — ₦{{ number_format($movement['amount'], 2) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="text-xs font-semibold text-gold-700 hover:text-gold-800">{{ __('Link') }}</button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('No lines yet — upload a CSV or add one by hand above.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Date') }}</th>
                                    <th class="px-4 py-3">{{ __('Description') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                    <th class="px-4 py-3">{{ __('Status') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($lines as $line)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $line->line_date->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $line->description }}</td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap {{ $line->isInflow() ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($line->amount, 2) }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <x-badge :color="match($line->status) { 'matched' => 'green', 'ignored' => 'gray', default => 'amber' }" class="capitalize">{{ $line->status }}</x-badge>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                                            @if ($bankReconciliation->status === 'in_progress')
                                                @if ($line->status === 'unmatched')
                                                    <details class="inline-block text-left">
                                                        <summary class="cursor-pointer text-xs font-semibold text-gold-700 hover:text-gold-800">{{ __('Match…') }}</summary>
                                                        <form method="POST" action="{{ route('bank-reconciliation.lines.match', [$bankReconciliation, $line]) }}" class="mt-2 flex items-center gap-2">
                                                            @csrf
                                                            <select name="source" required class="rounded-lg ring-1 ring-gray-300 border-0 text-xs focus:border-gold-500 focus:ring-gold-500">
                                                                <option value="">{{ __('Select…') }}</option>
                                                                @foreach ($unmatchedMovements as $movement)
                                                                    <option value="{{ $movement['source_type'] }}|{{ $movement['source_id'] }}">
                                                                        {{ $movement['date']->format('M j') }} — {{ $movement['description'] }} — ₦{{ number_format($movement['amount'], 2) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <button type="submit" class="text-xs font-semibold text-gold-700 hover:text-gold-800">{{ __('Link') }}</button>
                                                        </form>
                                                    </details>
                                                    <form method="POST" action="{{ route('bank-reconciliation.lines.ignore', [$bankReconciliation, $line]) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700 ml-2">{{ __('Ignore') }}</button>
                                                    </form>
                                                @elseif ($line->status === 'matched')
                                                    <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Unmatch') }}</button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Reconsider') }}</button>
                                                    </form>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('No lines yet — upload a CSV or add one by hand above.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $booksIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Recorded in the Books, Not Yet Matched to a Bank Line') }}</h3>
                </div>

                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-4">{{ __('Every paid payment and paid expense in this period that no bank statement line has been linked to yet.') }}</p>

                    <div class="sm:hidden space-y-3">
                        @forelse ($unmatchedMovements as $movement)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4 flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 truncate">{{ $movement['description'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $movement['date']->format('M j, Y') }}</p>
                                </div>
                                <p class="shrink-0 font-semibold {{ $movement['amount'] >= 0 ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($movement['amount'], 2) }}</p>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('Everything recorded in the books for this period is matched.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Date') }}</th>
                                    <th class="px-4 py-3">{{ __('Description') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($unmatchedMovements as $movement)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $movement['date']->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $movement['description'] }}</td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap {{ $movement['amount'] >= 0 ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($movement['amount'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('Everything recorded in the books for this period is matched.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($bankReconciliation->status === 'in_progress')
                        <form method="POST" action="{{ route('bank-reconciliation.complete', $bankReconciliation) }}" class="mt-6">
                            @csrf
                            <x-primary-button type="submit">{{ __('Complete Reconciliation') }}</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
