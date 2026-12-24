{{--
    A Service Applicant's profile - Section 8 of the Service Applicants
    proposal: personal details plus every application they've ever opened,
    across every category, with payment history and outstanding balances.
    Rendered by ServiceApplicantController::show().
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Service Applicant') }}
        </h2>
    </x-slot>

    @php
        $userIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $paymentStatusAccent = ['paid' => 'green', 'part_payment' => 'amber', 'unpaid' => 'red'];
    @endphp

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'payment-created')
                <p class="text-sm font-medium text-green-600">{{ __('Payment recorded.') }}</p>
            @elseif (session('status') === 'status-updated')
                <p class="text-sm font-medium text-green-600">{{ __('Status updated.') }}</p>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-navy text-gold-400">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $userIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-extrabold text-gray-900">{{ $applicant->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $applicant->phone }}{{ $applicant->email ? ' · '.$applicant->email : '' }}</p>
                        </div>
                    </div>
                    @if ($applicant->student)
                        <a href="{{ route('students.show', $applicant->student) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            {{ __('View Student Profile') }} ({{ $applicant->student->student_id_number }})
                        </a>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Alt. Phone') }}</p>
                        <p class="text-gray-800">{{ $applicant->alternative_phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Date of Birth') }}</p>
                        <p class="text-gray-800">{{ $applicant->date_of_birth?->format('M j, Y') ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Address') }}</p>
                        <p class="text-gray-800">{{ $applicant->address ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Outstanding Balance') }}</p>
                        <p class="font-bold {{ $applicant->totalOutstanding() > 0 ? 'text-red-600' : 'text-green-600' }}">₦{{ number_format($applicant->totalOutstanding(), 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-lg font-bold text-gray-900">{{ __('Service History') }}</h3>

                @forelse ($applicant->applications as $application)
                    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                            <div>
                                <p class="font-bold text-gray-900">{{ $application->categoryLabel() }}</p>
                                <p class="text-xs font-mono text-gray-400">{{ $application->reference }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ __('Applied') }} {{ $application->application_date->format('M j, Y') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-badge :color="$paymentStatusAccent[$application->paymentStatus()]">{{ __(ucwords(str_replace('_', ' ', $application->paymentStatus()))) }}</x-badge>
                                <x-badge color="blue">{{ $application->statusLabel() }}</x-badge>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm mb-4">
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Amount') }}</p>
                                <p class="font-semibold text-gray-800">₦{{ number_format($application->amount, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Paid') }}</p>
                                <p class="font-semibold text-gray-800">₦{{ number_format($application->amountPaid(), 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">{{ __('Balance') }}</p>
                                <p class="font-semibold {{ $application->balance() > 0 ? 'text-red-600' : 'text-gray-800' }}">₦{{ number_format($application->balance(), 2) }}</p>
                            </div>
                        </div>

                        @if ($application->payments->isNotEmpty())
                            <div class="mb-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-2">{{ __('Payment History') }}</p>
                                <ul class="divide-y divide-gray-100 text-sm">
                                    @foreach ($application->payments as $payment)
                                        <li class="py-2 flex items-center justify-between">
                                            <span class="text-gray-600">{{ $payment->paid_at->format('M j, Y') }} · {{ __(ucwords(str_replace('_', ' ', $payment->payment_method))) }}</span>
                                            <span class="font-semibold text-gray-800">₦{{ number_format($payment->amount, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (! $application->isTerminal())
                            <form method="post" action="{{ route('service-applicants.applications.status.update', [$applicant, $application]) }}" class="flex items-center gap-2 pt-4 border-t border-gray-100">
                                @csrf
                                @method('PATCH')
                                <x-select name="status" class="text-sm">
                                    @foreach ([...\App\Models\ServiceApplication::workflowFor($application->category), 'rejected'] as $statusOption)
                                        <option value="{{ $statusOption }}" @selected($application->status === $statusOption)>{{ \App\Models\ServiceApplication::STATUSES[$statusOption] }}</option>
                                    @endforeach
                                </x-select>
                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-navy hover:bg-navy-600 px-4 py-2 text-sm font-semibold text-white transition">
                                    {{ __('Update Status') }}
                                </button>
                                @if ($application->status_changed_by)
                                    <span class="text-xs text-gray-400">{{ __('Last changed by') }} {{ $application->statusChangedBy?->name }} {{ $application->status_changed_at?->diffForHumans() }}</span>
                                @endif
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">{{ __('No applications yet.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
