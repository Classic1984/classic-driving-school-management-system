<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Approval Centre') }}
        </h2>
    </x-slot>

    @php
        $typeAccent = [
            'discount' => ['border' => 'border-gold-500', 'badge' => 'bg-gold-100 text-gold-800'],
            'assessment' => ['border' => 'border-blue-500', 'badge' => 'bg-blue-100 text-blue-800'],
            'correction' => ['border' => 'border-purple-500', 'badge' => 'bg-purple-100 text-purple-800'],
            'enrollment_upgrade' => ['border' => 'border-green-500', 'badge' => 'bg-green-100 text-green-800'],
            'expense' => ['border' => 'border-teal-500', 'badge' => 'bg-teal-100 text-teal-800'],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-6">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                    <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                </span>
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Approval Centre') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Everything waiting on your sign-off, across the whole system, in one place.') }}</p>
                </div>
            </div>

            @if (session('status') === 'discount-request-approved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Discount approved and applied.') }}</p>
            @elseif (session('status') === 'discount-request-rejected')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Discount request rejected.') }}</p>
            @elseif (session('status') === 'correction-request-resolved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Correction request marked resolved.') }}</p>
            @elseif (session('status') === 'correction-request-rejected')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Correction request rejected.') }}</p>
            @elseif (session('status') === 'assessment-request-approved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Assessment confirmed.') }}</p>
            @elseif (session('status') === 'assessment-request-rejected')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Assessment recommendation rejected.') }}</p>
            @elseif (session('status') === 'enrollment-upgrade-request-approved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Upgrade approved and applied.') }}</p>
            @elseif (session('status') === 'enrollment-upgrade-request-rejected')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Upgrade request rejected.') }}</p>
            @elseif (session('status') === 'expense-request-approved')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Expense approved - mark it paid once the money actually goes out.') }}</p>
            @elseif (session('status') === 'expense-request-rejected')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Expense request rejected.') }}</p>
            @endif

            @if ($errors->any())
                <p class="mb-4 text-sm font-medium text-red-600">{{ $errors->first() }}</p>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 mb-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                    </span>
                    <h3 class="text-lg font-bold text-gray-900">
                        {{ __('Pending Approvals') }} — {{ $approvals->count() }}
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4">
                @forelse ($approvals as $index => $approval)
                    @php
                        $item = $approval['model'];
                        $accent = $typeAccent[$approval['type']];
                        // An expense request has no student - it's a
                        // business expense, not something raised about a
                        // specific student's record.
                        $initials = $approval['type'] === 'expense'
                            ? 'EX'
                            : collect(explode(' ', $item->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                        $budgetUsage = $approval['type'] === 'expense'
                            ? \App\Models\ExpenseBudget::usageFor($item->category, $item->expense_date->month, $item->expense_date->year)
                            : null;
                    @endphp
                    <div class="rounded-xl bg-white ring-1 ring-gray-200 border-l-4 {{ $accent['border'] }} p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $accent['badge'] }}">
                                    @if ($approval['type'] === 'discount')
                                        {{ __('Discount Request') }}
                                    @elseif ($approval['type'] === 'assessment')
                                        {{ __('Assessment Recommendation') }}
                                    @elseif ($approval['type'] === 'enrollment_upgrade')
                                        {{ __(':type Upgrade Request', ['type' => $item->upgrade_type === 'tier' ? 'Tier' : 'Programme']) }}
                                    @elseif ($approval['type'] === 'expense')
                                        {{ __('Expense Request') }}
                                    @else
                                        {{ __('Student Information Change') }}
                                    @endif
                                </span>

                                <div class="mt-2 flex items-center gap-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $index + 1 }}.
                                        @if ($approval['type'] === 'expense')
                                            {{ __('Expense') }} — {{ \App\Models\Expense::categoryLabels()[$item->category] ?? $item->category }}
                                        @else
                                            <a href="{{ route('students.show', $item->student) }}" class="text-gold-600 hover:underline">{{ $item->student->name }}</a>
                                            @if ($approval['type'] === 'discount')
                                                — {{ __('Discount on :course', ['course' => $item->course->name]) }}
                                            @elseif ($approval['type'] === 'assessment')
                                                — {{ __(':result on :course', ['result' => ucfirst($item->result), 'course' => $item->course->name]) }}
                                            @elseif ($approval['type'] === 'enrollment_upgrade')
                                                — {{ __(':from → :to', ['from' => $item->fromCourse->name, 'to' => $item->toCourse->name]) }}
                                            @else
                                                — {{ __('Change :field', ['field' => $item->fieldLabel()]) }}
                                            @endif
                                        @endif
                                    </p>
                                </div>

                                @if ($approval['type'] === 'discount')
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Course') }}: {{ $item->course->name }}
                                        &middot;
                                        {{ __('Original Fee') }}: ₦{{ number_format($item->original_fee, 2) }}
                                        &middot;
                                        {{ __('Discount') }}: ₦{{ number_format($item->discount_amount, 2) }}
                                        &middot;
                                        {{ __('Final Fee') }}: ₦{{ number_format($item->final_fee, 2) }}
                                    </p>
                                    @if ($item->reason)
                                        <p class="mt-1 text-sm text-gray-500">{{ __('Reason') }}: {{ config("discounts.reasons.{$item->reason}", $item->reason) }}</p>
                                    @endif
                                @elseif ($approval['type'] === 'assessment')
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Course') }}: {{ $item->course->name }}
                                        @if ($item->score !== null)
                                            &middot; {{ __('Score') }}: {{ $item->score }}
                                        @endif
                                    </p>
                                    @if ($item->remarks)
                                        <p class="mt-1 text-sm text-gray-500">{{ __('Remarks') }}: {{ $item->remarks }}</p>
                                    @endif
                                @elseif ($approval['type'] === 'enrollment_upgrade')
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Current Fee') }}: ₦{{ number_format($item->previous_fee, 2) }}
                                        &middot;
                                        {{ __('New Fee') }}: ₦{{ number_format($item->new_fee, 2) }}
                                        &middot;
                                        {{ __('Balance to Collect') }}: ₦{{ number_format($item->upgrade_cost, 2) }}
                                    </p>
                                    @if ($item->amount_paid !== null)
                                        <p class="mt-1 text-sm text-gray-500">{{ __('Requested to collect now') }}: ₦{{ number_format($item->amount_paid, 2) }} ({{ __(ucfirst(str_replace('_', ' ', $item->payment_method))) }})</p>
                                    @endif
                                @elseif ($approval['type'] === 'expense')
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Amount') }}: ₦{{ number_format($item->amount, 2) }}
                                        &middot;
                                        {{ __('Date') }}: {{ $item->expense_date->format('M j, Y') }}
                                        @if ($item->receipt_photo_path)
                                            &middot; <a href="{{ Storage::disk('public')->url($item->receipt_photo_path) }}" target="_blank" class="text-gold-600 hover:underline">{{ __('View Receipt') }}</a>
                                        @endif
                                    </p>
                                    @if ($item->description)
                                        <p class="mt-1 text-sm text-gray-500">{{ __('Description') }}: {{ $item->description }}</p>
                                    @endif
                                    @if ($budgetUsage['level'] === 'over')
                                        <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            {{ __('Over the :category budget for :month (:percent% used) — approving requires a justification', ['category' => \App\Models\Expense::categoryLabels()[$item->category] ?? $item->category, 'month' => $item->expense_date->format('F Y'), 'percent' => $budgetUsage['percentage']]) }}
                                        </p>
                                    @elseif ($budgetUsage['level'] === 'warning')
                                        <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            {{ __(':percent% of the :category budget for :month already used', ['category' => \App\Models\Expense::categoryLabels()[$item->category] ?? $item->category, 'month' => $item->expense_date->format('F Y'), 'percent' => $budgetUsage['percentage']]) }}
                                        </p>
                                    @endif
                                @else
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ $item->fieldLabel() }}: <span class="line-through text-gray-400">{{ $item->current_value }}</span> → <span class="font-medium">{{ $item->requested_value }}</span>
                                    </p>
                                    @if ($item->reason)
                                        <p class="mt-1 text-sm text-gray-500">{{ __('Reason') }}: {{ $item->reason }}</p>
                                    @endif
                                @endif

                                <p class="mt-2 text-xs text-gray-400">
                                    {{ __('Requested by :name on :date', ['name' => $item->requestedBy?->name ?? '—', 'date' => $item->created_at->format('l, M j, Y g:i A')]) }}
                                </p>
                            </div>

                            <div class="flex flex-col items-stretch gap-2 shrink-0 whitespace-nowrap">
                                @if ($approval['type'] === 'discount')
                                    <form method="post" action="{{ route('discount-requests.approve', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Approve') }}</button>
                                    </form>
                                    <form method="post" action="{{ route('discount-requests.reject', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 hover:bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-600 transition">{{ __('Reject') }}</button>
                                    </form>
                                @elseif ($approval['type'] === 'assessment')
                                    <form method="post" action="{{ route('assessment-requests.approve', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Confirm') }}</button>
                                    </form>
                                    <form method="post" action="{{ route('assessment-requests.reject', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 hover:bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-600 transition">{{ __('Reject') }}</button>
                                    </form>
                                @elseif ($approval['type'] === 'enrollment_upgrade')
                                    <form method="post" action="{{ route('enrollment-upgrade-requests.approve', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Approve') }}</button>
                                    </form>
                                    <form method="post" action="{{ route('enrollment-upgrade-requests.reject', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 hover:bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-600 transition">{{ __('Reject') }}</button>
                                    </form>
                                @elseif ($approval['type'] === 'expense')
                                    @if ($budgetUsage['level'] === 'over')
                                        <button type="button" x-data="" x-on:click="$dispatch('open-modal', 'approve-expense-{{ $item->id }}')" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Approve') }}</button>
                                    @else
                                        <form method="post" action="{{ route('expenses.approve', $item) }}">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Approve') }}</button>
                                        </form>
                                    @endif
                                    <button type="button" x-data="" x-on:click="$dispatch('open-modal', 'reject-expense-{{ $item->id }}')" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 hover:bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-600 transition">{{ __('Reject') }}</button>
                                @else
                                    <a href="{{ route('students.edit', $item->student) }}" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg ring-1 ring-gold-300 hover:bg-gold-50 px-3 py-1.5 text-sm font-semibold text-gold-700 transition">{{ __('Edit Student') }}</a>
                                    <form method="post" action="{{ route('student-correction-requests.resolve', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-green-50 hover:bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700 transition">{{ __('Mark Resolved') }}</button>
                                    </form>
                                    <form method="post" action="{{ route('student-correction-requests.reject', $item) }}">
                                        @csrf
                                        @method('patch')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 hover:bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-600 transition">{{ __('Reject') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($approval['type'] === 'expense')
                        <x-modal name="reject-expense-{{ $item->id }}" :show="false" focusable>
                            <form method="post" action="{{ route('expenses.reject', $item) }}" class="p-6">
                                @csrf
                                @method('patch')

                                <h2 class="text-lg font-medium text-gray-900">{{ __('Reject this expense request?') }}</h2>
                                <p class="mt-1 text-sm text-gray-600">{{ __('A reason is required so the submitter knows why.') }}</p>

                                <div class="mt-4">
                                    <x-input-label for="rejection_reason_{{ $item->id }}" value="{{ __('Reason') }}" />
                                    <textarea id="rejection_reason_{{ $item->id }}" name="rejection_reason" rows="3" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gold-400 focus:ring-gold-400"></textarea>
                                </div>

                                <div class="mt-6 flex justify-end gap-3">
                                    <x-secondary-button type="button" x-on:click="$dispatch('close')">{{ __('Cancel') }}</x-secondary-button>
                                    <x-danger-button type="submit">{{ __('Reject') }}</x-danger-button>
                                </div>
                            </form>
                        </x-modal>

                        @if ($budgetUsage['level'] === 'over')
                            <x-modal name="approve-expense-{{ $item->id }}" :show="false" focusable>
                                <form method="post" action="{{ route('expenses.approve', $item) }}" class="p-6">
                                    @csrf
                                    @method('patch')

                                    <h2 class="text-lg font-medium text-gray-900">{{ __('Approve over-budget expense?') }}</h2>
                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ __('This would push :category spending for :month to :percent% of its budget. Record a justification to approve it anyway.', ['category' => \App\Models\Expense::categoryLabels()[$item->category] ?? $item->category, 'month' => $item->expense_date->format('F Y'), 'percent' => $budgetUsage['percentage']]) }}
                                    </p>

                                    <div class="mt-4">
                                        <x-input-label for="budget_override_justification_{{ $item->id }}" value="{{ __('Justification') }}" />
                                        <textarea id="budget_override_justification_{{ $item->id }}" name="budget_override_justification" rows="3" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gold-400 focus:ring-gold-400"></textarea>
                                    </div>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <x-secondary-button type="button" x-on:click="$dispatch('close')">{{ __('Cancel') }}</x-secondary-button>
                                        <x-primary-button type="submit">{{ __('Approve') }}</x-primary-button>
                                    </div>
                                </form>
                            </x-modal>
                        @endif
                    @endif
                @empty
                    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 text-center text-sm text-gray-500">
                        {{ __('Nothing pending — all caught up.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
