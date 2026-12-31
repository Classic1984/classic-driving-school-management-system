<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payroll Run — :month', ['month' => $payrollRun->month->format('F Y')]) }}
        </h2>
    </x-slot>

    @php
        $receiptIconPath = 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185ZM9.75 9h.008v.008H9.75V9Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM14.25 12h.008v.008h-.008V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z';
        $arrowLeftIconPath = 'M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18';
    @endphp

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'payroll-run-paid')
                <div class="rounded-lg bg-green-50 ring-1 ring-green-200 text-green-800 px-4 py-3 text-sm">{{ __('Payroll processed — an Expense was recorded for each person.') }}</div>
            @endif

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $receiptIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $payrollRun->month->format('F Y') }}</h3>
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                            <x-badge :color="$payrollRun->isPaid() ? 'green' : 'amber'" class="capitalize">{{ $payrollRun->status }}</x-badge>
                            @if ($payrollRun->isPaid())
                                {{ __('Processed by :name on :date', ['name' => $payrollRun->processedBy?->name ?? 'Unknown', 'date' => $payrollRun->processed_at->format('M j, Y g:i A')]) }}
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('payroll.index') }}" class="inline-flex items-center gap-1.5 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowLeftIconPath }}" /></svg>
                    {{ __('Back to Payroll') }}
                </a>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $receiptIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Payslips') }}</h3>
                </div>

                <div class="p-6">
                    <div class="sm:hidden space-y-3">
                        @foreach ($payrollRun->items as $item)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 truncate">{{ $item->payee_name }}</p>
                                    <p class="text-sm text-gray-600">₦{{ number_format($item->amount, 2) }}</p>
                                </div>
                                @if ($payrollRun->isPaid())
                                    <a href="{{ route('payroll.runs.payslip', [$payrollRun, $item]) }}" class="shrink-0 text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Payslip') }}</a>
                                @endif
                            </div>
                        @endforeach
                        <div class="rounded-xl bg-gold-50 ring-1 ring-gold-100 p-4 flex items-center justify-between">
                            <p class="font-bold text-gray-900">{{ __('Total') }}</p>
                            <p class="font-bold text-gray-900">₦{{ number_format($payrollRun->totalAmount(), 2) }}</p>
                        </div>
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Name') }}</th>
                                    <th class="px-4 py-3 text-right">{{ __('Amount') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($payrollRun->items as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 font-semibold">{{ $item->payee_name }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-900">₦{{ number_format($item->amount, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            @if ($payrollRun->isPaid())
                                                <a href="{{ route('payroll.runs.payslip', [$payrollRun, $item]) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Payslip') }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="font-bold border-t-2 border-gray-300">
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ __('Total') }}</td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-900">₦{{ number_format($payrollRun->totalAmount(), 2) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if ($payrollRun->isDraft())
                        <form method="POST" action="{{ route('payroll.runs.pay', $payrollRun) }}" class="mt-6" onsubmit="return confirm('{{ __('This will record a paid Expense for each person above. Continue?') }}')">
                            @csrf
                            <x-primary-button type="submit">{{ __('Process Payroll — ₦:total', ['total' => number_format($payrollRun->totalAmount(), 2)]) }}</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
