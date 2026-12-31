<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bank Reconciliation — :start – :end', ['start' => $bankReconciliation->period_start->format('M j'), 'end' => $bankReconciliation->period_end->format('M j, Y')]) }}
        </h2>
    </x-slot>

    @php
        $bankIconPath = 'M8.25 21v-7.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 .75.75V21M3 9l9-6 9 6m-18 0v10.5A1.5 1.5 0 0 0 4.5 21h15a1.5 1.5 0 0 0 1.5-1.5V9M3 9l1.5-1M21 9l-1.5-1';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $uploadIconPath = 'M7.5 7.5h-.75A2.25 2.25 0 0 0 4.5 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-7.5a2.25 2.25 0 0 0-2.25-2.25h-.75m-6-3 3-3m0 0 3 3m-3-3v11.25';
        $downloadIconPath = 'M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M7.5 12 12 16.5m0 0 4.5-4.5M12 16.5V3';
        $linesIconPath = 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5';
        $booksIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
        $arrowLeftIconPath = 'M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18';
        $searchIconPath = 'm21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z';
        $linkIconPath = 'M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244';
        $noSymbolIconPath = 'M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636';
        $arrowPathIconPath = 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99';
        $ellipsisIconPath = 'M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z';
        $checkCircleIconPath = 'm4.5 12.75 6 6 9-13.5';
        $swapIconPath = 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5';
        $xmarkIconPath = 'M6 18 18 6M6 6l12 12';
        $eyeIconPath = 'M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z';
        $eyePupilIconPath = 'M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
        $trashIconPath = 'm14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0';

        $totalLines = $bankReconciliation->lines->count();
        $matchedCount = $bankReconciliation->lines->where('status', 'matched')->count();
        $unmatchedCount = $bankReconciliation->lines->where('status', 'unmatched')->count();
        $ignoredCount = $bankReconciliation->lines->where('status', 'ignored')->count();

        $statusMessages = [
            'reconciliation-started' => __('Reconciliation started.'),
            'line-added' => __('Line added.'),
            'line-matched' => __('Line matched.'),
            'line-unmatched' => __('Line unmatched.'),
            'line-ignored' => __('Line marked as ignored.'),
            'line-deleted' => __('Line deleted.'),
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
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Bank Reconciliation') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Match bank statement transactions with your accounting records.') }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($bankReconciliation->status === 'in_progress')
                        <a href="#add-lines" class="inline-flex items-center gap-1.5 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $uploadIconPath }}" /></svg>
                            {{ __('Import CSV') }}
                        </a>
                    @endif
                    <a href="{{ route('bank-reconciliation.report', $bankReconciliation) }}" class="inline-flex items-center gap-1.5 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $downloadIconPath }}" /></svg>
                        {{ __('Download Report') }}
                    </a>
                    <a href="{{ route('bank-reconciliation.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowLeftIconPath }}" /></svg>
                        {{ __('Back to Reconciliations') }}
                    </a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl bg-navy text-white">
                <svg class="pointer-events-none absolute right-0 top-0 h-full w-56 text-gold-400/10 hidden sm:block" fill="none" viewBox="0 0 160 110" preserveAspectRatio="xMidYMid meet">
                    <path stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M20 95h120M26 95V48M44 95V48M62 95V48M80 95V48M98 95V48M116 95V48M134 95V48M14 48 80 15l66 33M30 48h100" />
                    <text x="80" y="76" text-anchor="middle" font-size="19" font-weight="800" fill="currentColor" font-family="Georgia, serif" letter-spacing="2">BANK</text>
                </svg>

                <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 px-6 py-5">
                    <div class="flex items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-gold-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <p class="text-xl font-extrabold">{{ $bankReconciliation->period_start->format('M j') }} – {{ $bankReconciliation->period_end->format('M j, Y') }}</p>
                                <x-badge :color="$bankReconciliation->isCompleted() ? 'green' : 'amber'" class="capitalize">{{ str_replace('_', ' ', $bankReconciliation->status) }}</x-badge>
                            </div>
                            @if ($bankReconciliation->opening_balance !== null || $bankReconciliation->closing_balance !== null)
                                <p class="mt-1 text-sm text-navy-200">
                                    @if ($bankReconciliation->opening_balance !== null) {{ __('Opening Balance: ₦:amount', ['amount' => number_format($bankReconciliation->opening_balance, 2)]) }} @endif
                                    @if ($bankReconciliation->closing_balance !== null) &nbsp;|&nbsp; {{ __('Closing Balance: ₦:amount', ['amount' => number_format($bankReconciliation->closing_balance, 2)]) }} @endif
                                </p>
                            @endif
                            @if ($bankReconciliation->isCompleted())
                                <p class="mt-1 text-sm text-navy-200">{{ __('Completed by :name on :date', ['name' => $bankReconciliation->completedBy?->name ?? 'Unknown', 'date' => $bankReconciliation->completed_at->format('M j, Y g:i A')]) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @php
                $statTiles = [
                    ['label' => 'Bank Lines', 'value' => $totalLines, 'bg' => 'bg-navy', 'text' => 'text-white', 'subtext' => 'text-gray-400', 'icon' => 'bg-gold-500/15 text-gold-400', 'path' => $swapIconPath],
                    ['label' => 'Matched', 'value' => $matchedCount, 'bg' => 'bg-green-50 ring-1 ring-green-100', 'text' => 'text-green-700', 'subtext' => 'text-green-700/70', 'icon' => 'bg-green-100 text-green-600', 'path' => $checkCircleIconPath],
                    ['label' => 'Unmatched', 'value' => $unmatchedCount, 'bg' => 'bg-amber-50 ring-1 ring-amber-100', 'text' => 'text-amber-700', 'subtext' => 'text-amber-700/70', 'icon' => 'bg-amber-100 text-amber-600', 'path' => $arrowPathIconPath],
                    ['label' => 'Ignored', 'value' => $ignoredCount, 'bg' => 'bg-red-50 ring-1 ring-red-100', 'text' => 'text-red-700', 'subtext' => 'text-red-700/70', 'icon' => 'bg-red-100 text-red-600', 'path' => $xmarkIconPath],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($statTiles as $tile)
                    <div class="rounded-xl {{ $tile['bg'] }} p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $tile['icon'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tile['path'] }}" /></svg>
                        </span>
                        <p class="mt-3 text-2xl font-extrabold {{ $tile['text'] }}">{{ $tile['value'] }}</p>
                        <p class="text-xs {{ $tile['subtext'] }}">{{ __($tile['label']) }}</p>
                    </div>
                @endforeach
            </div>

            @if ($bankReconciliation->status === 'in_progress')
                <div id="add-lines" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden scroll-mt-6">
                    <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                        <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $uploadIconPath }}" /></svg>
                        <h3 class="text-base font-bold text-navy">{{ __('Add Bank Statement Lines') }}</h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-6">
                        <div>
                            <p class="text-xs text-gray-500 mb-2">{{ __('Upload a CSV with columns: date, description, amount (amount signed — positive for money in, negative for money out).') }}</p>
                            <form method="POST" action="{{ route('bank-reconciliation.upload', $bankReconciliation) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <input type="file" name="statement" accept=".csv,.txt" required class="text-sm">
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-navy-700 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $uploadIconPath }}" /></svg>
                                    {{ __('Upload CSV') }}
                                </button>
                            </form>
                        </div>

                        <div class="hidden lg:flex flex-col items-center">
                            <div class="w-px flex-1 bg-gray-200"></div>
                            <span class="my-2 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gold-100 text-[11px] font-bold text-gold-700">{{ __('OR') }}</span>
                            <div class="w-px flex-1 bg-gray-200"></div>
                        </div>
                        <div class="lg:hidden flex items-center gap-3 text-xs font-bold text-gray-400">
                            <span class="h-px flex-1 bg-gray-200"></span>{{ __('OR') }}<span class="h-px flex-1 bg-gray-200"></span>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-700 mb-2">{{ __('Add one line manually:') }}</p>
                            <form method="POST" action="{{ route('bank-reconciliation.lines.store', $bankReconciliation) }}" class="flex flex-wrap items-end gap-2">
                                @csrf
                                <input type="date" name="line_date" required class="rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                <input type="text" name="description" placeholder="{{ __('Description') }}" required class="flex-1 min-w-[140px] rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">₦</span>
                                    <input type="number" step="0.01" name="amount" placeholder="{{ __('Amount') }}" required class="w-28 rounded-lg ring-1 ring-gray-300 border-0 pl-6 text-sm focus:border-gold-500 focus:ring-gold-500">
                                </div>
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2 text-sm font-bold text-navy transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9" /></svg>
                                    {{ __('Add Line') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden" x-data="{
                search: '',
                statusFilter: 'all',
                matchesFilter(description, status) {
                    const searchOk = this.search === '' || description.toLowerCase().includes(this.search.toLowerCase());
                    const statusOk = this.statusFilter === 'all' || this.statusFilter === status;
                    return searchOk && statusOk;
                },
            }">
                <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $linesIconPath }}" /></svg>
                        <h3 class="text-base font-bold text-navy">{{ __('Bank Statement Lines') }}</h3>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $searchIconPath }}" /></svg>
                            <input type="search" x-model="search" placeholder="{{ __('Search description...') }}" class="w-full sm:w-48 rounded-lg border-0 bg-white/90 pl-8 pr-3 py-1.5 text-sm text-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-navy/30">
                        </div>
                        <select x-model="statusFilter" class="rounded-lg border-0 bg-white/90 pl-3 pr-8 py-1.5 text-sm text-gray-700 focus:ring-2 focus:ring-navy/30">
                            <option value="all">{{ __('Filter: All') }}</option>
                            <option value="unmatched">{{ __('Unmatched') }}</option>
                            <option value="matched">{{ __('Matched') }}</option>
                            <option value="ignored">{{ __('Ignored') }}</option>
                        </select>
                    </div>
                </div>

                <div class="p-6">
                    @php $lines = $bankReconciliation->lines->sortBy('line_date')->values(); @endphp

                    <div class="sm:hidden space-y-3">
                        @forelse ($lines as $line)
                            <div
                                data-description="{{ $line->description }}"
                                data-status="{{ $line->status }}"
                                x-show="matchesFilter($el.dataset.description, $el.dataset.status)"
                                class="rounded-xl ring-1 ring-gray-200 p-4"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-800 truncate">{{ $line->description }}</p>
                                        <p class="text-xs text-gray-500">{{ $line->line_date->format('M j, Y') }}</p>
                                    </div>
                                    <p class="shrink-0 font-semibold {{ $line->isInflow() ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($line->amount, 2) }}</p>
                                </div>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ match($line->status) { 'matched' => 'bg-green-50 text-green-700', 'ignored' => 'bg-gray-100 text-gray-600', default => 'bg-amber-50 text-amber-700' } }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ match($line->status) { 'matched' => 'bg-green-500', 'ignored' => 'bg-gray-400', default => 'bg-amber-500' } }}"></span>
                                        {{ $line->status }}
                                    </span>
                                    @if ($bankReconciliation->status === 'in_progress')
                                        <div class="flex items-center gap-3">
                                            @if ($line->status === 'matched')
                                                <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Unmatch') }}</button>
                                                </form>
                                            @elseif ($line->status === 'ignored')
                                                <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Reconsider') }}</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('bank-reconciliation.lines.ignore', [$bankReconciliation, $line]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">{{ __('Ignore') }}</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('bank-reconciliation.lines.destroy', [$bankReconciliation, $line]) }}" onsubmit="return confirm('{{ __('Delete this line? This cannot be undone.') }}')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">{{ __('Delete') }}</button>
                                            </form>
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
                                @if ($line->status === 'matched')
                                    <div class="mt-2 border-t border-gray-100 pt-2">
                                        <a href="{{ $line->matched_type === 'payment' ? route('payments.show', $line->matched_id) : route('expenses.show', $line->matched_id) }}" class="text-xs font-semibold text-gold-700 hover:text-gold-800">{{ __('View Matched Record') }}</a>
                                    </div>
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
                                    <th class="px-4 py-3">{{ __('#') }}</th>
                                    <th class="px-4 py-3">{{ __('Date') }}</th>
                                    <th class="px-4 py-3">{{ __('Description') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                    <th class="px-4 py-3">{{ __('Status') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($lines as $line)
                                    <tr
                                        data-description="{{ $line->description }}"
                                        data-status="{{ $line->status }}"
                                        x-show="matchesFilter($el.dataset.description, $el.dataset.status)"
                                    >
                                        <td class="px-4 py-3 text-sm text-gray-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $line->line_date->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $line->description }}</td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap {{ $line->isInflow() ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($line->amount, 2) }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ match($line->status) { 'matched' => 'bg-green-50 text-green-700', 'ignored' => 'bg-gray-100 text-gray-600', default => 'bg-amber-50 text-amber-700' } }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ match($line->status) { 'matched' => 'bg-green-500', 'ignored' => 'bg-gray-400', default => 'bg-amber-500' } }}"></span>
                                                {{ $line->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="flex items-center justify-end gap-1.5">
                                                @if ($bankReconciliation->status === 'in_progress')
                                                    @if ($line->status === 'unmatched')
                                                        <details class="inline-block text-left">
                                                            <summary class="inline-flex cursor-pointer items-center gap-1 rounded-lg ring-1 ring-gold-400 bg-gold-50 px-2.5 py-1.5 text-xs font-bold text-gold-700 hover:bg-gold-100 transition">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $linkIconPath }}" /></svg>
                                                                {{ __('Match') }}
                                                            </summary>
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
                                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg ring-1 ring-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                                                                {{ __('Ignore') }}
                                                            </button>
                                                        </form>
                                                    @elseif ($line->status === 'matched')
                                                        <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg ring-1 ring-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $linkIconPath }}" /></svg>
                                                                {{ __('Unmatch') }}
                                                            </button>
                                                        </form>
                                                        <a href="{{ $line->matched_type === 'payment' ? route('payments.show', $line->matched_id) : route('expenses.show', $line->matched_id) }}" class="inline-flex items-center gap-1 rounded-lg ring-1 ring-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $eyeIconPath }}" /><path stroke-linecap="round" stroke-linejoin="round" d="{{ $eyePupilIconPath }}" /></svg>
                                                            {{ __('View') }}
                                                        </a>
                                                    @else
                                                        <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$bankReconciliation, $line]) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg ring-1 ring-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowPathIconPath }}" /></svg>
                                                                {{ __('Reconsider') }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                                @if ($bankReconciliation->status === 'in_progress')
                                                    <div class="relative inline-block" x-data="{ open: false, top: 0, left: 0 }">
                                                        <button
                                                            type="button"
                                                            x-ref="kebabBtn"
                                                            @click="
                                                                open = !open;
                                                                const rect = $refs.kebabBtn.getBoundingClientRect();
                                                                top = rect.bottom + window.scrollY + 4;
                                                                left = rect.right + window.scrollX - 176;
                                                            "
                                                            class="flex h-7 w-7 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition"
                                                        >
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ellipsisIconPath }}" /></svg>
                                                        </button>
                                                        <template x-teleport="body">
                                                            <div
                                                                x-show="open"
                                                                @click.outside="open = false"
                                                                x-cloak
                                                                :style="`position: absolute; top: ${top}px; left: ${left}px;`"
                                                                class="w-44 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-50 text-left"
                                                            >
                                                                <form method="POST" action="{{ route('bank-reconciliation.lines.destroy', [$bankReconciliation, $line]) }}" onsubmit="return confirm('{{ __('Delete this line? This cannot be undone.') }}')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="flex w-full items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $trashIconPath }}" /></svg>
                                                                        {{ __('Delete Line') }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </template>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('No lines yet — upload a CSV or add one by hand above.') }}</td></tr>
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
                            <div class="flex flex-col items-center rounded-xl bg-green-50 py-8 text-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $booksIconPath }}" /></svg>
                                </span>
                                <p class="mt-3 flex items-center gap-1.5 text-sm font-medium text-green-800">
                                    <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                                    {{ __('Everything recorded in the books for this period is matched.') }}
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('#') }}</th>
                                    <th class="px-4 py-3">{{ __('Date') }}</th>
                                    <th class="px-4 py-3">{{ __('Description') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($unmatchedMovements as $movement)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-400">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $movement['date']->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $movement['description'] }}</td>
                                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap {{ $movement['amount'] >= 0 ? 'text-green-700' : 'text-red-700' }}">₦{{ number_format($movement['amount'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm">
                                            <div class="mx-auto flex max-w-xs flex-col items-center rounded-xl bg-green-50 py-6">
                                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600">
                                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $booksIconPath }}" /></svg>
                                                </span>
                                                <p class="mt-3 flex items-center gap-1.5 font-medium text-green-800">
                                                    <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                                                    {{ __('Everything recorded in the books for this period is matched.') }}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 rounded-xl bg-white ring-1 ring-gray-200 p-4">
                @if ($bankReconciliation->status === 'in_progress')
                    <form method="POST" action="{{ route('bank-reconciliation.complete', $bankReconciliation) }}" onsubmit="return confirm('{{ __('Complete this reconciliation? You won\'t be able to add or change lines afterward.') }}')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-5 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                            {{ __('Complete Reconciliation') }}
                        </button>
                    </form>
                    <span class="hidden sm:block h-8 w-px bg-gray-200"></span>
                @endif
                <div class="flex flex-wrap items-center gap-2 text-sm text-gray-700">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-green-100 text-green-600">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                    </span>
                    <span class="font-semibold">{{ __('Reconciliation Result:') }}</span>
                    <span>{{ __(':count Matched', ['count' => $matchedCount]) }}</span>
                    <span class="text-gray-300">|</span>
                    <span>{{ __(':count Unmatched', ['count' => $unmatchedCount]) }}</span>
                    <span class="text-gray-300">|</span>
                    <span>{{ __(':count Ignored', ['count' => $ignoredCount]) }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
