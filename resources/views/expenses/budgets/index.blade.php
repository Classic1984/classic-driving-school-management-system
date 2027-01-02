<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Expense Budgets') }}
        </h2>
    </x-slot>

    @php
        $monthLabel = \Illuminate\Support\Carbon::create($year, $month, 1)->format('F Y');
        $levelStyles = [
            'ok' => ['bar' => 'bg-green-500', 'badge' => 'bg-green-100 text-green-700'],
            'warning' => ['bar' => 'bg-amber-500', 'badge' => 'bg-amber-100 text-amber-700'],
            'over' => ['bar' => 'bg-red-500', 'badge' => 'bg-red-100 text-red-700'],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Expense Budgets') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Set a monthly spending cap per category and track usage against it.') }}</p>
                </div>

                <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 hover:bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-700 transition">
                    {{ __('Back to Expenses') }}
                </a>
            </div>

            @if (session('status') === 'budget-saved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Budget saved.') }}</p>
            @endif

            <form method="get" action="{{ route('expenses.budgets.index') }}" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4 mb-6 flex flex-wrap items-center gap-3">
                <label class="text-sm font-medium text-gray-700">{{ __('Month') }}</label>
                <select name="month" class="rounded-lg border-gray-300 text-sm" onchange="this.form.submit()">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" @selected($m === $month)>{{ \Illuminate\Support\Carbon::create(null, $m, 1)->format('F') }}</option>
                    @endforeach
                </select>
                <select name="year" class="rounded-lg border-gray-300 text-sm" onchange="this.form.submit()">
                    @foreach (range(now()->year - 1, now()->year + 1) as $y)
                        <option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>
                    @endforeach
                </select>
                <span class="text-sm text-gray-500">{{ __('Viewing') }}: <strong>{{ $monthLabel }}</strong></span>
            </form>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-x-auto">
                <table class="min-w-[720px] w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-3">{{ __('Category') }}</th>
                            <th class="px-6 py-3">{{ __('Budget') }}</th>
                            <th class="px-6 py-3">{{ __('Actual') }}</th>
                            <th class="px-6 py-3">{{ __('Committed') }}</th>
                            <th class="px-6 py-3">{{ __('Available') }}</th>
                            <th class="px-6 py-3">{{ __('Usage') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($groups as $groupName => $rows)
                            <tr>
                                <td colspan="6" class="px-6 py-2 bg-gray-50 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($groupName) }}</td>
                            </tr>
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="px-6 py-3 font-medium text-gray-800">{{ $row['label'] }}</td>
                                    <td class="px-6 py-3">
                                        <form method="post" action="{{ route('expenses.budgets.store') }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="category" value="{{ $row['category'] }}">
                                            <input type="hidden" name="month" value="{{ $month }}">
                                            <input type="hidden" name="year" value="{{ $year }}">
                                            <span class="text-gray-400">₦</span>
                                            <input type="number" step="0.01" min="0" name="amount" value="{{ $row['budget'] ?: '' }}" placeholder="{{ __('Not set') }}" class="w-28 rounded-lg border-gray-300 text-sm">
                                            <button type="submit" class="text-xs font-semibold text-gold-600 hover:underline">{{ __('Save') }}</button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-3 text-gray-700">₦{{ number_format($row['actual'], 2) }}</td>
                                    <td class="px-6 py-3 text-gray-700">₦{{ number_format($row['committed'], 2) }}</td>
                                    <td class="px-6 py-3 {{ $row['budget'] > 0 && $row['available'] < 0 ? 'text-red-600 font-semibold' : 'text-gray-700' }}">
                                        {{ $row['budget'] > 0 ? '₦'.number_format($row['available'], 2) : '—' }}
                                    </td>
                                    <td class="px-6 py-3">
                                        @if ($row['budget'] > 0)
                                            <div class="flex items-center gap-2">
                                                <div class="h-2 w-24 rounded-full bg-gray-100 overflow-hidden">
                                                    <div class="h-full {{ $levelStyles[$row['level']]['bar'] }}" style="width: {{ min($row['percentage'], 100) }}%"></div>
                                                </div>
                                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $levelStyles[$row['level']]['badge'] }}">{{ $row['percentage'] }}%</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">{{ __('No budget set') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
