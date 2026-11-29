<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(\App\Models\Expense::ACCOUNTS[$account]) }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <a href="{{ route('smart-finance.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-600 hover:underline">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                {{ __('Smart Finance') }}
            </a>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <h3 class="text-2xl font-extrabold text-gray-900">{{ __(\App\Models\Expense::ACCOUNTS[$account]) }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    <div class="rounded-xl ring-1 ring-gray-200 p-4">
                        <p class="text-xs text-gray-500">{{ __('Allocated') }}</p>
                        <p class="text-xl font-bold text-gray-900">₦{{ number_format($balance['allocated'], 2) }}</p>
                    </div>
                    <div class="rounded-xl ring-1 ring-gray-200 p-4">
                        <p class="text-xs text-gray-500">{{ __('Spent') }}</p>
                        <p class="text-xl font-bold text-gray-900">₦{{ number_format($balance['spent'], 2) }}</p>
                    </div>
                    <div class="rounded-xl ring-1 ring-green-200 bg-green-50 p-4">
                        <p class="text-xs text-green-700">{{ __('Available') }}</p>
                        <p class="text-xl font-bold text-green-700">₦{{ number_format($balance['available'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <h4 class="text-sm font-bold text-gray-900 mb-4">{{ __('Transaction History') }}</h4>
                @if ($transactions->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('Nothing has been allocated to or spent from this account yet.') }}</p>
                @else
                    <div class="overflow-x-auto rounded-xl ring-1 ring-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    <th class="px-4 py-3">{{ __('Date') }}</th>
                                    <th class="px-4 py-3">{{ __('Description') }}</th>
                                    <th class="px-4 py-3">{{ __('Person') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($transactions->sortByDesc('date') as $transaction)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $transaction['date']->format('M j, Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $transaction['description'] }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $transaction['person'] ?? '—' }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-semibold {{ $transaction['amount'] >= 0 ? 'text-green-600' : 'text-gray-900' }}">
                                            {{ $transaction['amount'] >= 0 ? '+' : '' }}₦{{ number_format($transaction['amount'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
