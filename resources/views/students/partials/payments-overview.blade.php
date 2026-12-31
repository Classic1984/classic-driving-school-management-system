{{-- Financial Overview + Payments + Services, shared by the Overview and Payments tabs on students.show. --}}
@if (auth()->user()->isDirector())
    <div>
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">{{ __('Financial Overview') }}</h3>
            <div class="flex items-center gap-2">
                <a href="{{ route('students.statement', $student) }}">
                    <x-secondary-button type="button">{{ __('Download Statement') }}</x-secondary-button>
                </a>
                @if ($totalOutstanding > 0)
                    <a href="{{ route('payments.record.create', ['student_id' => $student->id]) }}">
                        <x-primary-button type="button">{{ __('Balance Payment') }}</x-primary-button>
                    </a>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
            <div class="relative overflow-hidden rounded-xl bg-navy p-4">
                <svg class="pointer-events-none absolute -right-3 -bottom-3 h-16 w-16 text-gold-500 opacity-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $receiptIconPath }}" /></svg>
                <p class="relative text-xs uppercase tracking-wider text-gold-400/80">{{ __('Total Charges') }}</p>
                <p class="relative text-2xl font-bold text-gold-400 mt-1">₦{{ number_format($totalCharges, 2) }}</p>
            </div>
            <div class="relative overflow-hidden rounded-xl bg-navy p-4">
                <svg class="pointer-events-none absolute -right-3 -bottom-3 h-16 w-16 text-gold-500 opacity-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                <p class="relative text-xs uppercase tracking-wider text-gold-400/80">{{ __('Total Paid') }}</p>
                <p class="relative text-2xl font-bold text-gold-400 mt-1">₦{{ number_format($totalOverviewPaid, 2) }}</p>
            </div>
            <div class="relative overflow-hidden rounded-xl bg-gold-400 p-4">
                <svg class="pointer-events-none absolute -right-3 -bottom-3 h-16 w-16 text-navy opacity-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                <p class="relative text-xs uppercase tracking-wider text-black/70">{{ __('Total Outstanding') }}</p>
                <p class="relative text-2xl font-bold text-navy mt-1">₦{{ number_format($totalOutstanding, 2) }}</p>
            </div>
        </div>

        @if ($financialOverview->isNotEmpty())
            <div class="sm:hidden space-y-3">
                @foreach ($financialOverview as $charge)
                    <div class="rounded-xl ring-1 ring-gray-200 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-gray-900">{{ $charge['label'] }}</span>
                            <x-badge :color="match ($charge['status']) {
                                'paid' => 'green',
                                'part_payment' => 'amber',
                                default => 'red',
                            }">{{ __(ucwords(str_replace('_', ' ', $charge['status']))) }}</x-badge>
                        </div>
                        <dl class="mt-2 grid grid-cols-3 gap-2 text-sm">
                            <div><dt class="text-xs text-gray-500">{{ __('Price') }}</dt><dd class="text-gray-700">{{ number_format($charge['price'], 2) }}</dd></div>
                            <div><dt class="text-xs text-gray-500">{{ __('Paid') }}</dt><dd class="text-gray-700">{{ number_format($charge['paid'], 2) }}</dd></div>
                            <div><dt class="text-xs text-gray-500">{{ __('Balance') }}</dt><dd class="text-gray-700">{{ number_format($charge['balance'], 2) }}</dd></div>
                        </dl>
                        @if ($charge['balance'] > 0)
                            <a href="{{ route('payments.record.create', ['student_id' => $student->id, 'charge_type' => $charge['type'], 'charge_id' => $charge['id']]) }}" class="mt-2 inline-block text-sm text-gold-600 hover:underline">
                                {{ __('Balance Payment') }}
                            </a>
                        @endif
                    </div>
                @endforeach
                <div class="rounded-xl bg-gold-50 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-gray-900">{{ __('TOTAL') }}</span>
                        <span class="text-sm font-bold text-gray-900">{{ $totalOutstanding > 0 ? __('Outstanding') : __('Paid') }}</span>
                    </div>
                    <dl class="mt-2 grid grid-cols-3 gap-2 text-sm">
                        <div><dt class="text-xs text-gray-500">{{ __('Price') }}</dt><dd class="font-bold text-gray-900">{{ number_format($totalCharges, 2) }}</dd></div>
                        <div><dt class="text-xs text-gray-500">{{ __('Paid') }}</dt><dd class="font-bold text-gray-900">{{ number_format($totalOverviewPaid, 2) }}</dd></div>
                        <div><dt class="text-xs text-gray-500">{{ __('Balance') }}</dt><dd class="font-bold text-gray-900">{{ number_format($totalOutstanding, 2) }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="hidden sm:block overflow-hidden rounded-xl ring-1 ring-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gold-50/60 text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                                <th class="px-3 py-3">{{ __('Item') }}</th>
                                <th class="px-3 py-3">{{ __('Price') }}</th>
                                <th class="px-3 py-3">{{ __('Paid') }}</th>
                                <th class="px-3 py-3">{{ __('Balance') }}</th>
                                <th class="px-3 py-3">{{ __('Status') }}</th>
                                <th class="px-3 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($financialOverview as $charge)
                                <tr>
                                    <td class="px-3 py-3 text-sm text-gray-900">{{ $charge['label'] }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($charge['price'], 2) }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($charge['paid'], 2) }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($charge['balance'], 2) }}</td>
                                    <td class="px-3 py-3 text-sm">
                                        <x-badge :color="match ($charge['status']) {
                                            'paid' => 'green',
                                            'part_payment' => 'amber',
                                            default => 'red',
                                        }">{{ __(ucwords(str_replace('_', ' ', $charge['status']))) }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm whitespace-nowrap">
                                        @if ($charge['balance'] > 0)
                                            <a href="{{ route('payments.record.create', ['student_id' => $student->id, 'charge_type' => $charge['type'], 'charge_id' => $charge['id']]) }}" class="text-sm text-gold-600 hover:underline">
                                                {{ __('Balance Payment') }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gold-50">
                                <td class="px-3 py-3 text-sm font-bold text-gray-900">{{ __('TOTAL') }}</td>
                                <td class="px-3 py-3 text-sm font-bold text-gray-900">{{ number_format($totalCharges, 2) }}</td>
                                <td class="px-3 py-3 text-sm font-bold text-gray-900">{{ number_format($totalOverviewPaid, 2) }}</td>
                                <td class="px-3 py-3 text-sm font-bold text-gray-900">{{ number_format($totalOutstanding, 2) }}</td>
                                <td class="px-3 py-3 text-sm font-bold text-gray-900">{{ $totalOutstanding > 0 ? __('Outstanding') : __('Paid') }}</td>
                                <td class="px-3 py-3 text-sm"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @else
            <p class="text-sm text-gray-500">{{ __('No charges yet.') }}</p>
        @endif
    </div>
@else
    <div>
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">{{ __('Financial Overview') }}</h3>
            <a href="{{ route('payments.record.create', ['student_id' => $student->id]) }}">
                <x-primary-button type="button">{{ __('Balance Payment') }}</x-primary-button>
            </a>
        </div>
        <p class="text-sm text-gray-500">{{ __('Charges and balances are only visible to a Director. Use "Balance Payment" to charge whatever this student currently owes.') }}</p>
    </div>
@endif

@php $paidPayments = $student->payments->where('status', 'paid'); @endphp
<div>
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">{{ __('Payments') }}</h3>
        <a href="{{ route('payments.record.create', ['student_id' => $student->id]) }}" class="text-sm text-gold-600 hover:underline">{{ __('Record a Payment') }}</a>
    </div>
    <form method="GET" action="{{ route('students.combined-receipt', $student) }}">
    <div class="sm:hidden space-y-3">
        @forelse ($student->payments as $payment)
            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-start gap-2">
                        @if ($paidPayments->count() >= 2 && $payment->status === 'paid')
                            <input type="checkbox" name="payment_ids[]" value="{{ $payment->id }}" class="mt-1 rounded border-gray-300 text-gold-600 focus:ring-gold-500">
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $payment->payment_date->format('l, M j, Y') }}</p>
                            <a href="{{ route('payments.show', $payment) }}" class="text-xs font-mono text-gold-600 hover:underline">{{ $payment->receipt_number }}</a>
                        </div>
                    </div>
                    <x-badge :color="match ($payment->status) {
                        'paid' => 'green',
                        'pending' => 'amber',
                        'failed' => 'red',
                        'refunded' => 'blue',
                        default => 'gray',
                    }" class="capitalize">{{ $payment->status }}</x-badge>
                </div>
                <p class="mt-2 text-sm text-gray-600">{{ $payment->description() }}</p>
                <p class="mt-1 text-sm font-semibold text-gray-800">₦{{ number_format($payment->amount, 2) }}</p>
                <p class="mt-1 text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }} &middot; {{ __('Recorded By') }}: {{ $payment->recordedBy?->name ?? '—' }}</p>
                <div class="mt-2 flex items-center gap-3 border-t border-gray-100 pt-2">
                    <a href="{{ route('payments.receipt', $payment) }}" class="text-sm text-gold-600 hover:underline">{{ __('Receipt') }}</a>
                    @if (auth()->user()->isDirector())
                        <a href="{{ route('payments.edit', $payment) }}" class="text-sm text-gold-600 hover:underline">{{ __('Edit') }}</a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center text-sm text-gray-500">{{ __('No payments recorded yet.') }}</p>
        @endforelse
        @if ($paidPayments->isNotEmpty())
            <div class="rounded-xl bg-gold-50 p-4 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-900">{{ __('Total paid') }}</span>
                <span class="text-sm font-bold text-gray-900">{{ number_format($paidPayments->sum('amount'), 2) }}</span>
            </div>
        @endif
    </div>

    <div class="hidden sm:block overflow-hidden rounded-xl ring-1 ring-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gold-50/60 text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                        @if ($paidPayments->count() >= 2)
                            <th class="px-3 py-3"></th>
                        @endif
                        <th class="px-3 py-3">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                {{ __('Date') }}
                            </span>
                        </th>
                        <th class="px-3 py-3">{{ __('Receipt') }}</th>
                        <th class="px-3 py-3">{{ __('Description') }}</th>
                        <th class="px-3 py-3">{{ __('Amount') }}</th>
                        <th class="px-3 py-3">{{ __('Method') }}</th>
                        <th class="px-3 py-3">{{ __('Status') }}</th>
                        <th class="px-3 py-3">{{ __('Recorded By') }}</th>
                        <th class="px-3 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($student->payments as $payment)
                        <tr>
                            @if ($paidPayments->count() >= 2)
                                <td class="px-3 py-3 text-sm text-gray-600">
                                    @if ($payment->status === 'paid')
                                        <input type="checkbox" name="payment_ids[]" value="{{ $payment->id }}" class="rounded border-gray-300 text-gold-600 focus:ring-gold-500">
                                    @endif
                                </td>
                            @endif
                            <td class="px-3 py-3 text-sm text-gray-600">{{ $payment->payment_date->format('l, M j, Y') }}</td>
                            <td class="px-3 py-3 text-sm font-mono text-xs">
                                <a href="{{ route('payments.show', $payment) }}" class="text-gold-600 hover:underline">{{ $payment->receipt_number }}</a>
                            </td>
                            <td class="px-3 py-3 text-sm text-gray-600">{{ $payment->description() }}</td>
                            <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-3 py-3 text-sm capitalize text-gray-600">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="px-3 py-3 text-sm">
                                <x-badge :color="match ($payment->status) {
                                    'paid' => 'green',
                                    'pending' => 'amber',
                                    'failed' => 'red',
                                    'refunded' => 'blue',
                                    default => 'gray',
                                }" class="capitalize">{{ $payment->status }}</x-badge>
                            </td>
                            <td class="px-3 py-3 text-sm text-gray-600">{{ $payment->recordedBy?->name ?? '—' }}</td>
                            <td class="px-3 py-3 text-sm whitespace-nowrap">
                                <a href="{{ route('payments.receipt', $payment) }}" class="text-sm text-gold-600 hover:underline">{{ __('Receipt') }}</a>
                                @if (auth()->user()->isDirector())
                                    <span class="text-gray-300">|</span>
                                    <a href="{{ route('payments.edit', $payment) }}" class="text-sm text-gold-600 hover:underline">{{ __('Edit') }}</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-6 text-center text-sm text-gray-500">{{ __('No payments recorded yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($paidPayments->isNotEmpty())
                    <tfoot>
                        <tr class="bg-gold-50">
                            <td colspan="{{ $paidPayments->count() >= 2 ? 4 : 3 }}" class="px-3 py-3 text-sm font-bold text-gray-900 text-right">{{ __('Total paid') }}</td>
                            <td colspan="5" class="px-3 py-3 text-sm font-bold text-gray-900">{{ number_format($paidPayments->sum('amount'), 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
    @if ($paidPayments->count() >= 2)
        <div class="mt-2 flex justify-end">
            <x-secondary-button type="submit">{{ __('Print Combined Receipt') }}</x-secondary-button>
        </div>
    @endif
    </form>
</div>

<div>
    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-2">{{ __('Services') }}</h3>

    <x-input-error class="mb-2" :messages="$errors->get('service_id')" />

    <div class="sm:hidden space-y-3">
        @forelse ($student->studentServices as $studentService)
            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-gray-900">{{ $studentService->service->name }}</span>
                    <x-badge :color="match ($studentService->status()) {
                        'paid' => 'green',
                        'part_payment' => 'amber',
                        default => 'red',
                    }">{{ __(ucwords(str_replace('_', ' ', $studentService->status()))) }}</x-badge>
                </div>
                @if (auth()->user()->isDirector())
                    <dl class="mt-2 grid grid-cols-3 gap-2 text-sm">
                        <div><dt class="text-xs text-gray-500">{{ __('Price') }}</dt><dd class="text-gray-700">{{ number_format($studentService->price, 2) }}</dd></div>
                        <div><dt class="text-xs text-gray-500">{{ __('Paid') }}</dt><dd class="text-gray-700">{{ number_format($studentService->amountPaid(), 2) }}</dd></div>
                        <div><dt class="text-xs text-gray-500">{{ __('Balance') }}</dt><dd class="text-gray-700">{{ number_format($studentService->balance(), 2) }}</dd></div>
                    </dl>
                @endif
                <div class="mt-2">
                    <p class="text-xs text-gray-500 mb-1">{{ __('Processing Status') }}</p>
                    <form method="post" action="{{ route('student-services.processing-status.update', $studentService) }}">
                        @csrf
                        @method('patch')
                        <x-select name="processing_status" class="text-sm" onchange="this.form.submit()">
                            @foreach (\App\Models\StudentService::PROCESSING_STATUSES as $value)
                                <option value="{{ $value }}" @selected($studentService->processing_status === $value)>{{ ucwords(str_replace('_', ' ', $value)) }}</option>
                            @endforeach
                        </x-select>
                    </form>
                    @if ($studentService->processingProgressPercent() !== null)
                        <div class="mt-1 text-xs text-gray-500">
                            {{ $studentService->processingProgressPercent() }}%
                            @if ($studentService->expectedReadyAt())
                                &middot; {{ __('Ready by :date', ['date' => $studentService->expectedReadyAt()->format('l, M j, Y')]) }}
                            @endif
                            @if ($studentService->isOverdueProcessing())
                                <x-badge color="red" class="ms-1">{{ __('Overdue') }}</x-badge>
                            @endif
                        </div>
                    @endif
                </div>
                @if (auth()->user()->isDirector() && $studentService->amountPaid() <= 0 && $studentService->processing_status === 'not_started')
                    <form method="post" action="{{ route('student-services.destroy', $studentService) }}" class="mt-2 border-t border-gray-100 pt-2" onsubmit="return confirm('{{ __('Remove this charge? This cannot be undone.') }}');">
                        @csrf
                        @method('delete')
                        <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Remove') }}</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-center text-sm text-gray-500">{{ __('No service charges yet.') }}</p>
        @endforelse
    </div>

    <div class="hidden sm:block overflow-hidden rounded-xl ring-1 ring-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gold-50/60 text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                        <th class="px-3 py-3">{{ __('Service') }}</th>
                        @if (auth()->user()->isDirector())
                            <th class="px-3 py-3">{{ __('Price') }}</th>
                            <th class="px-3 py-3">{{ __('Paid') }}</th>
                            <th class="px-3 py-3">{{ __('Balance') }}</th>
                        @endif
                        <th class="px-3 py-3">{{ __('Payment Status') }}</th>
                        <th class="px-3 py-3">{{ __('Processing Status') }}</th>
                        <th class="px-3 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($student->studentServices as $studentService)
                        <tr>
                            <td class="px-3 py-3 text-sm text-gray-900">{{ $studentService->service->name }}</td>
                            @if (auth()->user()->isDirector())
                                <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($studentService->price, 2) }}</td>
                                <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($studentService->amountPaid(), 2) }}</td>
                                <td class="px-3 py-3 text-sm text-gray-600">{{ number_format($studentService->balance(), 2) }}</td>
                            @endif
                            <td class="px-3 py-3 text-sm">
                                <x-badge :color="match ($studentService->status()) {
                                    'paid' => 'green',
                                    'part_payment' => 'amber',
                                    default => 'red',
                                }">{{ __(ucwords(str_replace('_', ' ', $studentService->status()))) }}</x-badge>
                            </td>
                            <td class="px-3 py-3 text-sm">
                                <form method="post" action="{{ route('student-services.processing-status.update', $studentService) }}">
                                    @csrf
                                    @method('patch')
                                    <x-select name="processing_status" class="text-sm" onchange="this.form.submit()">
                                        @foreach (\App\Models\StudentService::PROCESSING_STATUSES as $value)
                                            <option value="{{ $value }}" @selected($studentService->processing_status === $value)>{{ ucwords(str_replace('_', ' ', $value)) }}</option>
                                        @endforeach
                                    </x-select>
                                </form>
                                @if ($studentService->processingProgressPercent() !== null)
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $studentService->processingProgressPercent() }}%
                                        @if ($studentService->expectedReadyAt())
                                            &middot; {{ __('Ready by :date', ['date' => $studentService->expectedReadyAt()->format('l, M j, Y')]) }}
                                        @endif
                                        @if ($studentService->isOverdueProcessing())
                                            <x-badge color="red" class="ms-1">{{ __('Overdue') }}</x-badge>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-sm">
                                @if (auth()->user()->isDirector() && $studentService->amountPaid() <= 0 && $studentService->processing_status === 'not_started')
                                    <form method="post" action="{{ route('student-services.destroy', $studentService) }}" class="inline" onsubmit="return confirm('{{ __('Remove this charge? This cannot be undone.') }}');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Remove') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-6 text-center text-sm text-gray-500">{{ __('No service charges yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-input-error class="mt-2" :messages="$errors->get('studentService')" />

    @if ($availableServices->isNotEmpty())
        <form method="post" action="{{ route('students.services.store', $student) }}" class="mt-4 flex items-end gap-4">
            @csrf

            <div>
                <x-input-label for="service_id" :value="__('Charge for a Service')" />
                <x-select id="service_id" name="service_id" class="mt-1 block w-full" required>
                    @foreach ($availableServices as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} (₦{{ number_format($service->price, 2) }})</option>
                    @endforeach
                </x-select>
            </div>

            <x-primary-button>{{ __('Add Charge') }}</x-primary-button>
        </form>
    @endif
</div>
