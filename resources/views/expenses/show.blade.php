<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Expense Details') }}
        </h2>
    </x-slot>

    @php
        $banknotesIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
        $tagIconPath = 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $documentTextIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-1.519-3.75L12 17.25m0 0-1.481-3.75M12 17.25V21m-7.5-3.75h15A2.25 2.25 0 0 0 21 15V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75v8.5a2.25 2.25 0 0 0 2.25 2.25Z';
        $cameraIconPath = 'M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z';
        $arrowLeftIconPath = 'M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18';
    @endphp

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-4 mb-6">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                            <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-2xl font-extrabold text-gray-900">₦{{ number_format($expense->amount, 2) }}</h3>
                            <p class="text-sm text-gray-500">{{ \App\Models\Expense::categoryLabels()[$expense->category] ?? $expense->category }}</p>
                            @if ($expense->reference_number)
                                <p class="text-xs text-gray-400">{{ $expense->reference_number }}</p>
                            @endif
                        </div>
                        <x-badge :color="match ($expense->status) {
                            'draft' => 'gray',
                            'pending' => 'amber',
                            'approved' => 'blue',
                            'rejected' => 'red',
                            'paid' => 'green',
                            default => 'gray',
                        }">{{ __(\App\Models\Expense::STATUSES[$expense->status] ?? $expense->status) }}</x-badge>
                    </div>

                    @if ($expense->requested_by)
                        <div class="mb-6 rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                            {{ __('Submitted by :name', ['name' => $expense->requestedBy->name]) }}
                            @if ($expense->resolved_by)
                                &middot; {{ __(':action by :name', ['action' => $expense->status === 'rejected' ? 'Rejected' : 'Approved', 'name' => $expense->resolvedBy->name]) }}
                            @endif
                            @if ($expense->rejection_reason)
                                <p class="mt-1 text-gray-700">{{ __('Reason') }}: {{ $expense->rejection_reason }}</p>
                            @endif
                            @if ($expense->budget_override_justification)
                                <p class="mt-1 text-gray-700">{{ __('Budget Override Justification') }}: {{ $expense->budget_override_justification }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                            <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Category') }}</p>
                                <p class="text-sm font-bold text-gray-900">{{ \App\Models\Expense::categoryLabels()[$expense->category] ?? $expense->category }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                            <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Amount') }}</p>
                                <p class="text-sm font-bold text-gray-900">₦{{ number_format($expense->amount, 2) }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                            <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Expense Date') }}</p>
                                <p class="text-sm font-bold text-gray-900">{{ $expense->expense_date->format('l, M j, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                            <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentTextIconPath }}" /></svg>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Description') }}</p>
                                <p class="text-sm font-bold text-gray-900">{{ $expense->description ?? '—' }}</p>
                            </div>
                        </div>
                        @if ($expense->vendor)
                            <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                                <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Recipient / Vendor') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $expense->vendor }}</p>
                                </div>
                            </div>
                        @endif
                        @if ($expense->payment_method)
                            <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                                <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Payment Method') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ \App\Models\Expense::PAYMENT_METHODS[$expense->payment_method] ?? $expense->payment_method }}</p>
                                </div>
                            </div>
                        @endif
                        @if ($expense->department)
                            <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                                <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Department') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ \App\Models\Expense::DEPARTMENTS[$expense->department] ?? $expense->department }}</p>
                                </div>
                            </div>
                        @endif
                        @if ($expense->vehicle)
                            <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3">
                                <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Vehicle') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $expense->vehicle->name }}</p>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-3 sm:col-span-2">
                            <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cameraIconPath }}" /></svg>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Receipt Photo') }}</p>
                                @if ($expense->receipt_photo_path)
                                    <a href="{{ Storage::disk('public')->url($expense->receipt_photo_path) }}" target="_blank" rel="noopener">
                                        <img src="{{ Storage::disk('public')->url($expense->receipt_photo_path) }}" alt="{{ __('Receipt') }}" class="mt-1 h-24 w-24 object-cover rounded-md border border-gray-200 hover:opacity-80">
                                    </a>
                                @else
                                    <p class="text-sm font-bold text-gray-900">—</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mt-6">
                        @if ($expense->status === 'approved')
                            <form method="post" action="{{ route('expenses.pay', $expense) }}">
                                @csrf
                                @method('patch')
                                <x-primary-button type="submit">{{ __('Mark Paid') }}</x-primary-button>
                            </form>
                        @endif
                        @if ($expense->isEditableBy(auth()->user()))
                            <a href="{{ route('expenses.edit', $expense) }}">
                                <x-secondary-button type="button">{{ __('Edit') }}</x-secondary-button>
                            </a>
                        @endif
                        <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:underline">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowLeftIconPath }}" /></svg>
                            {{ __('Back to list') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
