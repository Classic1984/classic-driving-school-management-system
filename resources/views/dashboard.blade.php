<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl leading-tight text-white truncate">
            {{ __('Classic Driving School') }} <span class="text-navy-300 font-semibold">&amp; {{ __('Son Nigeria Limited') }}</span>
        </h2>
        <p class="text-sm font-semibold text-gold-300">{{ __('Safety. Skill. Confidence.') }}</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @php
                $greeting = match (true) {
                    now()->hour < 12 => __('Good Morning'),
                    now()->hour < 17 => __('Good Afternoon'),
                    default => __('Good Evening'),
                };
                $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');

                $kpiColors = [
                    'purple' => ['icon' => 'bg-purple-500/10 text-purple-400', 'value' => 'text-purple-400'],
                    'blue' => ['icon' => 'bg-blue-500/10 text-blue-400', 'value' => 'text-blue-400'],
                    'amber' => ['icon' => 'bg-gold-500/10 text-gold-400', 'value' => 'text-gold-400'],
                    'green' => ['icon' => 'bg-green-500/10 text-green-400', 'value' => 'text-green-400'],
                    'teal' => ['icon' => 'bg-teal-500/10 text-teal-400', 'value' => 'text-teal-400'],
                    'indigo' => ['icon' => 'bg-indigo-500/10 text-indigo-400', 'value' => 'text-indigo-400'],
                    'red' => ['icon' => 'bg-red-500/10 text-red-400', 'value' => 'text-red-400'],
                ];

                // Shared light-tile palette for every white card on this
                // page that carries a semantic 'color' key - the hero
                // cards, the At a Glance group panels, and the dark-navy
                // status panels further down (Today's Attendance,
                // Outstanding Payments, New Students, Training Statistics,
                // Total Payments, Service Processing) all read from this,
                // so a given color key (e.g. 'purple') always means the
                // same tile bg/ring/chip/text/edge combination.
                $tileColorClasses = [
                    'blue' => ['bg' => 'bg-blue-50', 'ring' => 'ring-blue-100', 'chip' => 'bg-blue-100 text-blue-700', 'text' => 'text-blue-600', 'edge' => 'border-blue-500'],
                    'green' => ['bg' => 'bg-green-50', 'ring' => 'ring-green-100', 'chip' => 'bg-green-100 text-green-700', 'text' => 'text-green-600', 'edge' => 'border-green-500'],
                    'teal' => ['bg' => 'bg-teal-50', 'ring' => 'ring-teal-100', 'chip' => 'bg-teal-100 text-teal-700', 'text' => 'text-teal-600', 'edge' => 'border-teal-500'],
                    'purple' => ['bg' => 'bg-purple-50', 'ring' => 'ring-purple-100', 'chip' => 'bg-purple-100 text-purple-700', 'text' => 'text-purple-600', 'edge' => 'border-purple-500'],
                    'violet' => ['bg' => 'bg-violet-50', 'ring' => 'ring-violet-100', 'chip' => 'bg-violet-100 text-violet-700', 'text' => 'text-violet-600', 'edge' => 'border-violet-500'],
                    'rose' => ['bg' => 'bg-rose-50', 'ring' => 'ring-rose-100', 'chip' => 'bg-rose-100 text-rose-700', 'text' => 'text-rose-600', 'edge' => 'border-rose-500'],
                    'red' => ['bg' => 'bg-red-50', 'ring' => 'ring-red-100', 'chip' => 'bg-red-100 text-red-700', 'text' => 'text-red-600', 'edge' => 'border-red-500'],
                    'pink' => ['bg' => 'bg-pink-50', 'ring' => 'ring-pink-100', 'chip' => 'bg-pink-100 text-pink-700', 'text' => 'text-pink-600', 'edge' => 'border-pink-500'],
                    'amber' => ['bg' => 'bg-amber-50', 'ring' => 'ring-amber-100', 'chip' => 'bg-amber-100 text-amber-700', 'text' => 'text-amber-600', 'edge' => 'border-amber-500'],
                    'orange' => ['bg' => 'bg-orange-50', 'ring' => 'ring-orange-100', 'chip' => 'bg-orange-100 text-orange-700', 'text' => 'text-orange-600', 'edge' => 'border-orange-500'],
                    'indigo' => ['bg' => 'bg-indigo-50', 'ring' => 'ring-indigo-100', 'chip' => 'bg-indigo-100 text-indigo-700', 'text' => 'text-indigo-600', 'edge' => 'border-indigo-500'],
                    'emerald' => ['bg' => 'bg-emerald-50', 'ring' => 'ring-emerald-100', 'chip' => 'bg-emerald-100 text-emerald-700', 'text' => 'text-emerald-600', 'edge' => 'border-emerald-500'],
                    'gray' => ['bg' => 'bg-gray-50', 'ring' => 'ring-gray-200', 'chip' => 'bg-gray-100 text-gray-600', 'text' => 'text-gray-500', 'edge' => 'border-gray-400'],
                ];
                $tileColor = fn (?string $key) => $tileColorClasses[$key] ?? $tileColorClasses['gray'];

                $kpiCards = [
                    [
                        'key' => 'active_students', 'label' => 'Active Students', 'color' => 'purple', 'currency' => false,
                        'icon' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
                        'subtext' => $newStudentTotals['month'] > 0 ? trans_choice('{1} :count new student this month|[2,*] :count new students this month', $newStudentTotals['month'], ['count' => $newStudentTotals['month']]) : __('No new students this month'),
                    ],
                    [
                        'key' => 'pending_payments', 'label' => 'Pending Payments', 'color' => 'amber', 'currency' => true,
                        'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
                        'subtext' => $todaysOperations['payments_pending_count'] > 0 ? trans_choice('{1} :count enrollment with a balance|[2,*] :count enrollments with a balance', $todaysOperations['payments_pending_count'], ['count' => $todaysOperations['payments_pending_count']]) : __('No pending payments'),
                    ],
                    [
                        'key' => 'completed_training', 'label' => 'Completed Training', 'color' => 'green', 'currency' => false,
                        'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                        'subtext' => $kpis['completed_training'] > 0 ? trans_choice('{1} :count enrollment completed overall|[2,*] :count enrollments completed overall', $kpis['completed_training'], ['count' => $kpis['completed_training']]) : __('No training completed yet'),
                    ],
                    [
                        'key' => 'active_vehicles', 'label' => 'Active Vehicles', 'color' => 'teal', 'currency' => false,
                        'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12',
                        'subtext' => $todaysOperations['vehicles_in_use'] > 0 ? trans_choice('{1} :count in use today|[2,*] :count in use today', $todaysOperations['vehicles_in_use'], ['count' => $todaysOperations['vehicles_in_use']]) : __('None in use today'),
                    ],
                    [
                        'key' => 'certificates_due', 'label' => 'Certificates Due', 'color' => 'indigo', 'currency' => false,
                        'icon' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0',
                        'subtext' => $kpis['certificates_due'] > 0 ? trans_choice('{1} :count enrollment awaiting a certificate|[2,*] :count enrollments awaiting a certificate', $kpis['certificates_due'], ['count' => $kpis['certificates_due']]) : __('No certificates due'),
                    ],
                    [
                        'key' => 'revenue_leakage', 'label' => 'Revenue Leakage', 'color' => 'red', 'currency' => true,
                        'icon' => 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941',
                        'subtext' => $revenueLeakage->isNotEmpty() ? trans_choice('{1} :count uncollected item|[2,*] :count uncollected items', $revenueLeakage->count(), ['count' => $revenueLeakage->count()]) : __('No revenue leakage'),
                    ],
                    [
                        'key' => 'at_risk_students', 'label' => 'At-Risk Students', 'color' => 'amber', 'currency' => false,
                        'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
                        'subtext' => $kpis['at_risk_students'] > 0 ? trans_choice('{1} :count student flagged for follow-up|[2,*] :count students flagged for follow-up', $kpis['at_risk_students'], ['count' => $kpis['at_risk_students']]) : __('No at-risk students'),
                    ],
                ];

                // Aggregate money figures (and the modals they open, generated
                // from this same array below) are Director-only - a secretary
                // sees no revenue/outstanding-balance totals anywhere.
                if (! auth()->user()->isDirector()) {
                    $kpiCards = array_values(array_filter($kpiCards, fn (array $card) => empty($card['currency'])));
                }
            @endphp

            @if (session('status') === 'service-status-updated')
                <p class="text-sm font-medium text-green-600 mb-4">{{ __(session('serviceStatusMessage', 'Processing status updated successfully.')) }}</p>
            @elseif (session('status') === 'service-status-unchanged')
                <p class="text-sm font-medium text-gold-600 mb-4">⚠️ {{ __(session('serviceStatusMessage', 'No change - that status was already set.')) }}</p>
            @endif

            <div class="relative overflow-hidden rounded-xl bg-navy mb-6">
                <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-4 w-full text-gold-500/70" viewBox="0 0 400 12" preserveAspectRatio="none"><path fill="currentColor" d="M0 6c50 6 100 6 150 0s100-6 150 0 100 6 100 6V12H0Z" /></svg>

                <div class="relative flex flex-col lg:flex-row lg:items-center gap-6 px-6 sm:px-8 py-7">
                    <div class="flex-1 min-w-0">
                        <h1 class="flex flex-wrap items-center gap-2 text-2xl font-bold text-white">
                            {{ $greeting }}, <span class="uppercase text-gold-400">{{ $firstName }}</span> 👋
                        </h1>
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-navy-200">
                            <svg class="h-4 w-4 text-navy-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                            {{ now()->format('l, M j, Y') }}
                        </p>
                    </div>

                    <div class="flex-1 min-w-0 border-t border-white/10 pt-5 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-6">
                        <p class="text-base sm:text-lg italic font-semibold text-white">&ldquo;{{ __('Safe Drivers. Better Roads. A Brighter Tomorrow.') }}&rdquo;</p>
                        <p class="mt-1.5 text-xs text-navy-300">{{ __('When you say Classic, you say it all.') }}</p>
                    </div>

                    <div class="hidden lg:block shrink-0" aria-hidden="true">
                        <svg width="190" height="76" viewBox="0 0 190 76" fill="none">
                            <path d="M4 68h182" stroke="#C9A66B" stroke-width="1.5" stroke-dasharray="7 6" opacity="0.5" />
                            <path d="M22 68c2-6 5-6 7 0M150 68c2-6 5-6 7 0" stroke="#C9A66B" stroke-width="2" stroke-linecap="round" opacity="0.6" />
                            <g stroke="#C9A66B" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" opacity="0.9">
                                <path d="M48 52a6 6 0 0 1 5.5-3.6h58a9 9 0 0 1 7.7 4.4l5 8.4a2 2 0 0 0 1.7 1h9a4 4 0 0 1 4 4v3.2a3 3 0 0 1-3 3H57.5m-27 0H41a3 3 0 0 0 3-3v-3.2a4 4 0 0 1 2.3-3.6l9.2-4.4" />
                                <path d="M58 52v-9a3 3 0 0 1 3-3h28a3 3 0 0 1 3 3v9" />
                                <circle cx="66" cy="69.5" r="6.5" />
                                <circle cx="118" cy="69.5" r="6.5" />
                            </g>
                        </svg>
                    </div>
                </div>
            </div>

            @php
                // Shown to everyone, same as the Training Expired tile below
                // it - a secretary needs to see which students are locked
                // out for an overdue balance (and how much) just as much as
                // a director does, since they're the one at the front desk
                // fielding "why can't I train today" questions.
                $heroCards = [];
                // Only count students locked for an overdue balance - not
                // ones locked because their training period expired, since
                // this tile is specifically about money owed, not every
                // reason a student can be locked out.
                $lockedForBalanceEnrollments = $lockedEnrollments->where('locked_reason', 'overdue_balance');
                $heroCards[] = [
                    'title' => 'Locked Balance', 'value' => '₦'.number_format($lockedForBalanceEnrollments->sum(fn (\App\Models\Enrollment $enrollment) => $enrollment->balance()), 2), 'color' => 'red', 'solid' => 'navy',
                    'icon' => 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z',
                    'sub' => $lockedForBalanceEnrollments->isNotEmpty() ? trans_choice('{1} student locked out for balance|[2,*] :count students locked out for balance', $lockedForBalanceEnrollments->count(), ['count' => $lockedForBalanceEnrollments->count()]) : __('No students locked out for balance'),
                    'modal' => 'locked-balance-modal',
                ];
                // Not money, so not Director-gated - everyone who sees the
                // locked-student count further down can see this tile too.
                $trainingExpiredEnrollments = $lockedEnrollments->where('locked_reason', 'training_period_expired');
                $heroCards[] = [
                    'title' => 'Training Expired', 'value' => number_format($trainingExpiredEnrollments->count()), 'color' => 'orange', 'solid' => 'gold',
                    'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    'sub' => $trainingExpiredEnrollments->isNotEmpty() ? trans_choice('{1} student past the training period|[2,*] :count students past the training period', $trainingExpiredEnrollments->count(), ['count' => $trainingExpiredEnrollments->count()]) : __('No students past the training period'),
                    'modal' => 'training-expired-modal',
                ];
                $heroCards = [...$heroCards, ...[
                    [
                        // Walk-in-only registrants (no course enrollment) are
                        // their own separate tile right after this one, not
                        // mixed into this count - matching how the Students
                        // index itself (what this tile links to) only lists
                        // students actually enrolled in a course.
                        'title' => 'Total Students', 'value' => number_format($stats['students_in_program']), 'color' => 'purple', 'solid' => 'blue',
                        'icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z',
                        'sub' => __('Enrolled in a training program'),
                        'href' => route('students.index'),
                    ],
                    [
                        'title' => 'Walk-in Students', 'value' => number_format($stats['students_walkin_only']), 'color' => 'teal', 'solid' => 'green',
                        'icon' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z',
                        'sub' => __('Not enrolled in a program'),
                        'href' => route('students.index', ['enrollment' => 'walkin']),
                    ],
                    [
                        'title' => 'Training Today', 'value' => number_format($kpis['training_today']), 'color' => 'blue', 'solid' => 'purple',
                        'icon' => 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
                        'sub' => number_format($kpis['training_today']).' '.__('Students').' · '.number_format($todaysOperations['vehicles_in_use']).' '.__('Vehicles'),
                        'href' => route('training-report.index', ['period' => 'today']),
                    ],
                    [
                        'title' => 'Paid Today', 'value' => '₦'.number_format($stats['payments'], 2), 'color' => 'green', 'solid' => 'teal',
                        'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
                        'sub' => __('Pending').': ₦'.number_format($kpis['pending_payments'], 2),
                        'modal' => 'todays-payments-modal',
                    ],
                    [
                        'title' => 'Certificates Issued', 'value' => number_format($stats['certificates']), 'color' => 'indigo', 'solid' => 'blue',
                        'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                        'sub' => __('Due').': '.number_format($kpis['certificates_due']).' · '.__("Learner's Permit").': '.number_format(max(0, $learnersPermitStats['charged'] - $learnersPermitStats['completed'])),
                        'href' => route('certificates.index'),
                    ],
                ]];
                // Director-only, same restriction as the Approval Centre
                // link itself and the matching rows elsewhere on this page -
                // a secretary has no route to view or act on these.
                if (auth()->user()->isDirector()) {
                    $heroCards[] = [
                        'title' => 'Pending Approvals', 'value' => number_format($todaysOperations['pending_approvals']), 'color' => 'red', 'solid' => 'red',
                        'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                        'sub' => $todaysOperations['pending_approvals'] > 0 ? trans_choice('{1} request awaiting review|[2,*] :count requests awaiting review', $todaysOperations['pending_approvals'], ['count' => $todaysOperations['pending_approvals']]) : __('No pending approvals'),
                        'href' => route('approvals.index'),
                    ];
                }

                // Bold, fully-saturated tile backgrounds for the hero row
                // only - distinct from $tileColorClasses's light/50-shade
                // palette used everywhere else on this page, since these
                // are the one spot the mockup shows solid color blocks.
                $heroSolidClasses = [
                    'navy' => ['bg' => 'bg-navy', 'text' => 'text-white', 'subtext' => 'text-navy-200', 'chip' => 'bg-gold-500/20 text-gold-400'],
                    'gold' => ['bg' => 'bg-gold-500', 'text' => 'text-navy', 'subtext' => 'text-navy/70', 'chip' => 'bg-navy/10 text-navy'],
                    'blue' => ['bg' => 'bg-blue-700', 'text' => 'text-white', 'subtext' => 'text-blue-100', 'chip' => 'bg-white/15 text-white'],
                    'green' => ['bg' => 'bg-green-700', 'text' => 'text-white', 'subtext' => 'text-green-100', 'chip' => 'bg-white/15 text-white'],
                    'purple' => ['bg' => 'bg-purple-700', 'text' => 'text-white', 'subtext' => 'text-purple-100', 'chip' => 'bg-white/15 text-white'],
                    'teal' => ['bg' => 'bg-teal-700', 'text' => 'text-white', 'subtext' => 'text-teal-100', 'chip' => 'bg-white/15 text-white'],
                    'red' => ['bg' => 'bg-red-700', 'text' => 'text-white', 'subtext' => 'text-red-100', 'chip' => 'bg-white/15 text-white'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 {{ match (true) {
                // 8 (a director's full set) divides evenly into two rows of
                // 4. 7 doesn't divide evenly into any column count up to 6
                // (fitting it to 6, as the >= 6 case below would, leaves a
                // near-empty trailing row), so 4 columns there too gives the
                // tidiest available split (4-then-3) if that count is ever
                // reached again.
                count($heroCards) === 8 => 'lg:grid-cols-4',
                count($heroCards) === 7 => 'lg:grid-cols-4',
                count($heroCards) >= 6 => 'lg:grid-cols-6',
                count($heroCards) === 5 => 'lg:grid-cols-5',
                default => 'lg:grid-cols-4',
            } }} gap-4 mb-6">
                @foreach ($heroCards as $card)
                    @php $heroTag = ! empty($card['modal']) ? 'button' : 'a'; $heroColor = $heroSolidClasses[$card['solid'] ?? 'navy']; @endphp
                    <{{ $heroTag }}
                        @if ($heroTag === 'a') href="{{ $card['href'] }}" @else type="button" x-data x-on:click="$dispatch('open-modal', '{{ $card['modal'] }}')" @endif
                        class="relative overflow-hidden rounded-xl {{ $heroColor['bg'] }} p-5 text-left shadow-sm transition hover:brightness-110"
                    >
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $heroColor['chip'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                        </span>
                        <p class="mt-4 text-sm font-medium {{ $heroColor['text'] }}">{{ __($card['title']) }}</p>
                        <p class="text-2xl font-extrabold tabular-nums {{ $heroColor['text'] }} whitespace-nowrap"><x-naira-value :value="$card['value']" /></p>
                        <p class="mt-2 text-xs {{ $heroColor['subtext'] }}">{{ $card['sub'] }}</p>
                    </{{ $heroTag }}>
                @endforeach
            </div>

            @php
                $quickActions = array_filter([
                    [
                        'label' => 'Add Student', 'href' => route('students.create'),
                        'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z',
                    ],
                    [
                        'label' => 'Record Payment', 'href' => route('payments.record.create'),
                        'icon' => 'M12 7.5v9m-4.5-9v9m9-9v9M3.75 6.75h16.5M3.75 6.75A1.5 1.5 0 0 1 5.25 5.25h13.5a1.5 1.5 0 0 1 1.5 1.5m-16.5 0v10.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V6.75',
                    ],
                    [
                        'label' => 'Register Service', 'href' => route('service-management.index'),
                        'icon' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0',
                    ],
                    auth()->user()->canManageCourses() ? [
                        'label' => 'Schedule Training', 'href' => route('attendances.create'),
                        'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5M12 12.75h.008v.008H12v-.008Z',
                    ] : null,
                    [
                        'label' => 'Issue Certificate', 'href' => route('certificates.create'),
                        'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                    ],
                    auth()->user()->canManageCourses() ? [
                        'label' => 'Add Vehicle', 'href' => route('vehicles.create'),
                        'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12',
                    ] : null,
                ]);

                // chipIcon/decoIcon hold raw multi-element SVG markup (not a
                // single path's "d" value like the icon arrays elsewhere on
                // this page) because a couple of these glyphs - the
                // steering wheel, the coin stack, the medal - need more
                // than one shape. They're fixed developer-authored strings
                // below, never user input, so outputting them unescaped is
                // safe.
                $glanceBarGroups = [
                    [
                        'label' => 'Students', 'sub' => 'New This Month', 'value' => number_format($newStudentTotals['month']), 'href' => route('student-registration-report.index', ['period' => 'month']),
                        'chipIcon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                        'decoIcon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />',
                    ],
                    [
                        'label' => 'Training & Operations', 'sub' => 'Training Today', 'value' => number_format($todaysOperations['training_sessions']), 'href' => route('training-report.index', ['period' => 'today']),
                        'chipIcon' => '<circle cx="12" cy="12" r="8.25" /><circle cx="12" cy="12" r="2" /><path stroke-linecap="round" d="M12 5.25v3M12 15.75v3M6.5 8.5l2.6 1.8M14.9 13.7l2.6 1.8M6.5 15.5l2.6-1.8M14.9 10.3l2.6-1.8" />',
                        'decoIcon' => '<path stroke-linecap="round" d="M4 20c4-10 8-14 16-16" /><path stroke-linecap="round" stroke-dasharray="2 2" d="M6 18c3.5-8 7-11.5 13-13.5" />',
                    ],
                    [
                        'label' => 'Finance', 'sub' => 'Pending Payments', 'value' => '₦'.number_format($kpis['pending_payments'], 2), 'href' => null,
                        'chipIcon' => '<ellipse cx="12" cy="17.3" rx="7" ry="2.3" /><path d="M5 17.3V15M19 17.3V15" /><ellipse cx="12" cy="13" rx="7" ry="2.3" /><path d="M5 13V9.5M19 13V9.5" /><ellipse cx="12" cy="7.2" rx="7" ry="2.3" />',
                        'decoIcon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />',
                    ],
                    [
                        'label' => 'Certificates & Services', 'sub' => 'Certificates Due', 'value' => number_format($kpis['certificates_due']), 'href' => null,
                        'chipIcon' => '<circle cx="12" cy="8.5" r="4.25" /><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12.2 8 21l4-2.2L16 21l-1.5-8.8" /><path stroke-linecap="round" stroke-linejoin="round" d="m10.2 8.4 1.1 1.1 2.3-2.4" />',
                        'decoIcon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0" />',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6 items-stretch">
                <div class="lg:col-span-2 relative overflow-hidden rounded-2xl ring-2 ring-gold-500/60 bg-navy p-5 sm:p-6">
                    <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-3 w-full text-gold-500/70" viewBox="0 0 400 12" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 6c50 6 100 6 150 0s100-6 150 0 100 6 100 6V12H0Z" /></svg>

                    <div class="relative flex items-center justify-between gap-3 mb-5">
                        <h2 class="flex items-center gap-2 font-serif text-xl sm:text-2xl font-bold">
                            <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20V13M10 20V8M16 20V4" /></svg>
                            <span class="text-white">{{ __('At a') }}</span> <span class="text-gold-400">{{ __('Glance') }}</span>
                        </h2>
                        <x-application-logo class="hidden sm:block h-14 w-14 shrink-0 rounded-full ring-2 ring-gold-400/70" />
                    </div>

                    <div class="relative grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($glanceBarGroups as $group)
                            @php $glanceTag = $group['href'] ? 'a' : 'div'; @endphp
                            <{{ $glanceTag }}
                                @if ($group['href']) href="{{ $group['href'] }}" @endif
                                class="group relative flex items-center gap-3 overflow-hidden rounded-xl border border-gold-500/40 bg-navy-900/60 p-4 {{ $group['href'] ? 'transition hover:border-gold-400' : '' }}"
                            >
                                <span class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-navy-800 text-gold-400 ring-1 ring-gold-400/40">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">{!! $group['chipIcon'] !!}</svg>
                                </span>
                                <span class="relative z-10 h-9 w-px shrink-0 bg-gold-500/50"></span>
                                <span class="relative z-10 min-w-0">
                                    <span class="block text-xs font-bold uppercase tracking-wide text-white">{{ __($group['label']) }}</span>
                                    <span class="block text-lg font-extrabold text-white whitespace-nowrap">{{ $group['value'] }}</span>
                                    <span class="block text-xs text-navy-300">{{ __($group['sub']) }}</span>
                                </span>
                                <svg class="pointer-events-none absolute -right-3 -bottom-3 h-16 w-16 text-white/[0.06]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">{!! $group['decoIcon'] !!}</svg>
                            </{{ $glanceTag }}>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 p-5 sm:p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-3 py-1.5 text-xs font-bold text-navy-900">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z" /></svg>
                            {{ __('Quick Actions') }}
                        </span>
                        <span class="h-px flex-1 bg-gold-300"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($quickActions as $action)
                            <a href="{{ $action['href'] }}" class="flex items-center gap-3 rounded-xl border border-gold-500/50 bg-navy px-3 py-3.5 transition hover:border-gold-400 hover:bg-navy-700">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-navy-700 text-gold-400 ring-1 ring-gold-400/30">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}" /></svg>
                                </span>
                                <span class="text-[11px] font-bold leading-tight text-white">{{ __($action['label']) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mb-6">
                @php
                    // Same four groups/rows as before (Students / Training &
                    // Operations / Finance / Certificates & Services) - only
                    // the container/row markup below changed, from dark
                    // tiles to light cards. Every href, modal trigger, and
                    // computed value is untouched, so the <x-modal> blocks
                    // right after this section keep working exactly as they
                    // did before this redesign.
                    $summaryGroups = [
                        [
                            'title' => 'Students',
                            'icon' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
                            'rows' => [
                                // Total Students/Walk-in Students (the exact
                                // same $stats['students_in_program']/
                                // ['students_walkin_only'] figures) and
                                // Pending Approvals already have their own
                                // hero tiles above - no need to restate them
                                // here too.
                                ['label' => 'New This Month', 'value' => number_format($newStudentTotals['month']), 'href' => route('student-registration-report.index', ['period' => 'month']), 'color' => 'gray', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
                                ['label' => 'At-Risk Students', 'value' => number_format($kpis['at_risk_students']), 'modal' => 'at_risk_students-modal', 'color' => 'red', 'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'],
                                ['label' => 'Eligible for Upgrade', 'value' => number_format($upgradeEligible->count()), 'modal' => 'upgrade-eligible-modal', 'color' => 'gray', 'icon' => 'M8.25 6.75 12 3m0 0 3.75 3.75M12 3v18'],
                                ['label' => 'Upgrade Window Closed', 'value' => number_format($upgradeClosed->count()), 'modal' => 'upgrade-closed-modal', 'color' => 'gray', 'icon' => 'M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                            ],
                        ],
                        [
                            'title' => 'Training & Operations',
                            'icon' => 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
                            'rows' => [
                                // Students Trained Today restated the exact
                                // same $kpis['training_today'] figure as the
                                // Training Today hero tile above, so it's
                                // dropped (and its drilldown modal with it -
                                // see the $kpiCards comment near the top of
                                // this file).
                                ['label' => 'Training Today', 'value' => number_format($todaysOperations['training_sessions']), 'href' => route('training-report.index', ['period' => 'today']), 'color' => 'gray', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
                                ['label' => 'Active Vehicles', 'value' => number_format($kpis['active_vehicles']), 'modal' => 'active_vehicles-modal', 'color' => 'gray', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12'],
                                ['label' => 'Vehicle(s) In Use Today', 'value' => number_format($todaysOperations['vehicles_in_use']), 'href' => route('vehicles.index'), 'color' => 'gray', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12'],
                                ['label' => 'Active Instructors', 'value' => number_format($stats['instructors']), 'href' => route('instructors.index'), 'color' => 'gray', 'icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z'],
                                ['label' => 'Completed Training', 'value' => number_format($kpis['completed_training']), 'modal' => 'completed_training-modal', 'color' => 'green', 'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
                                // "Absent Today" reads straight off the live Today's
                                // Attendance roster (same modal), not the finalized
                                // Attendance rows the week/month/year figures use - see
                                // FinalizeDailyAttendance for why those two sources
                                // differ during the day.
                                ['label' => 'Absent Today', 'value' => number_format($absentToday->count()), 'modal' => 'absent-today-modal', 'color' => 'red', 'icon' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                                ['label' => 'Absent This Week', 'value' => number_format($absenceStats['week']), 'href' => route('absence-report.index', ['period' => 'week']), 'color' => 'amber', 'icon' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                                ['label' => 'Absent This Month', 'value' => number_format($absenceStats['month']), 'href' => route('absence-report.index', ['period' => 'month']), 'color' => 'orange', 'icon' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                                ['label' => 'Absent This Year', 'value' => number_format($absenceStats['year']), 'href' => route('absence-report.index', ['period' => 'year']), 'color' => 'red', 'icon' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                            ],
                        ],
                        [
                            'title' => 'Finance',
                            'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
                            'rows' => [
                                // Paid Today already has its own hero tile
                                // above (same $stats['payments'] figure and
                                // the same modal) - no need to restate it
                                // here too.
                                [
                                    'label' => 'Pending Payments', 'value' => '₦'.number_format($kpis['pending_payments'], 2), 'color' => 'amber',
                                    'icon' => 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5',
                                    // The aggregate figure is open to any staff role, but the
                                    // drill-down (which students, how much each) stays
                                    // Director-only - so only a Director gets the modal trigger.
                                    ...(auth()->user()->isDirector() ? ['modal' => 'pending_payments-modal'] : []),
                                ],
                                // Revenue Leakage is Director-only, same as before.
                                ...(auth()->user()->isDirector() ? [
                                    ['label' => 'Revenue Leakage', 'value' => '₦'.number_format($kpis['revenue_leakage'], 2), 'modal' => 'revenue_leakage-modal', 'color' => 'red', 'icon' => 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941'],
                                ] : []),
                            ],
                        ],
                        [
                            'title' => 'Certificates & Services',
                            'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                            'rows' => [
                                // Certificates Issued already has its own
                                // hero tile above (same $stats['certificates']
                                // figure and the same link) - no need to
                                // restate it here too.
                                ['label' => 'Certificates Due', 'value' => number_format($kpis['certificates_due']), 'modal' => 'certificates_due-modal', 'color' => 'amber', 'icon' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0'],
                                ['label' => "Learner's Permit Pending", 'value' => number_format(max(0, $learnersPermitStats['charged'] - $learnersPermitStats['completed'])), 'href' => '#learners-permit-requests', 'color' => 'amber', 'icon' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0'],
                                ['label' => "Driver's License Pending", 'value' => number_format(max(0, $driversLicenseStats['charged'] - $driversLicenseStats['completed'])), 'href' => '#drivers-license-requests', 'color' => 'amber', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12'],
                            ],
                        ],
                    ];

                    $rowTag = fn (array $row) => ! empty($row['modal']) ? 'button' : (! empty($row['href']) ? 'a' : 'div');

                    // Every row/group above already carries a semantic
                    // 'color' key (red for at-risk, green for in-program,
                    // amber for pending, etc.) - reuses the same tile
                    // palette as the hero cards above so a color key means
                    // the same thing everywhere on this page.
                    $glanceColor = $tileColor;

                    // No secretary-facing "all payments" listing exists (that
                    // page is Director-only), so the Finance panel gets no
                    // "View All" link for anyone but a Director.
                    $panelViewAll = [
                        'Students' => route('students.index'),
                        'Training & Operations' => route('enrolled-trainees.index'),
                        'Finance' => auth()->user()->isDirector() ? route('payment-reports.index') : null,
                        'Certificates & Services' => route('certificates.index'),
                    ];

                    // A one-click way to jump straight to a pre-filled
                    // Expense form for recording an investment/saving
                    // return - Expenses itself is Director-only.
                    $panelExtraAction = [
                        'Finance' => auth()->user()->isDirector()
                            ? ['label' => 'Investment Return', 'href' => route('expenses.create', ['category' => 'investment_return'])]
                            : null,
                    ];
                @endphp

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-gold-800">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                        {{ __('Detailed Breakdown') }}
                    </span>
                    <span class="h-px flex-1 bg-gray-100"></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    @php
                        // Every panel shows its first 5 rows by default and
                        // collapses the rest behind "Show N more" - without
                        // this, a long panel (Training & Operations has 10
                        // rows) stretches far past a short one (Finance has
                        // as few as 2), so the row of panels ends up a messy,
                        // uneven staircase instead of a clean grid.
                        $visibleRowCount = 5;
                    @endphp
                    @foreach ($summaryGroups as $group)
                        @php
                            $hiddenRowCount = max(0, count($group['rows']) - $visibleRowCount);
                        @endphp
                        <div class="rounded-xl bg-white ring-1 ring-gray-200 shadow-sm overflow-hidden" x-data="{ expanded: false }">
                            <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1 bg-navy px-5 py-4">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}" /></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold uppercase tracking-widest text-white">{{ __($group['title']) }}</h3>
                                        @if (! empty($panelExtraAction[$group['title']]))
                                            <a href="{{ $panelExtraAction[$group['title']]['href'] }}" class="mt-0.5 block text-xs font-semibold text-gold-300 hover:text-gold-200">{{ __($panelExtraAction[$group['title']]['label']) }}</a>
                                        @endif
                                    </div>
                                </div>
                                @if ($panelViewAll[$group['title']] ?? null)
                                    <a href="{{ $panelViewAll[$group['title']] }}" class="inline-flex shrink-0 items-center gap-0.5 text-sm font-semibold text-gold-400 hover:text-gold-300">
                                        {{ __('View All') }}
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                                    </a>
                                @endif
                            </div>

                            <div class="p-5">
                                <div class="divide-y divide-gray-100">
                                    @foreach ($group['rows'] as $row)
                                        @php $tag = $rowTag($row); $rowColor = $glanceColor($row['color'] ?? null); @endphp
                                        <{{ $tag }}
                                            @if ($tag === 'a') href="{{ $row['href'] }}" @endif
                                            @if ($tag === 'button') type="button" x-on:click="$dispatch('open-modal', '{{ $row['modal'] }}')" @endif
                                            @if ($loop->index >= $visibleRowCount) x-show="expanded" @endif
                                            class="group flex flex-wrap items-start justify-between gap-x-3 gap-y-1 py-3 text-left w-full {{ $tag !== 'div' ? 'transition hover:bg-gray-50 rounded-lg -mx-2 px-2' : '' }}"
                                        >
                                            <span class="flex items-start gap-2 text-base text-gray-600">
                                                <svg class="h-5 w-5 shrink-0 mt-0.5 {{ $rowColor['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $row['icon'] }}" /></svg>
                                                <span>{{ __($row['label']) }}</span>
                                            </span>
                                            {{-- ml-auto, not justify-between alone, keeps the value flush
                                                 right whether it shares the line with the label or - when a
                                                 long label and a wide value (e.g. a large currency figure)
                                                 don't both fit - wraps onto a line of its own. --}}
                                            <span class="shrink-0 ml-auto text-xl font-extrabold tabular-nums whitespace-nowrap {{ $rowColor['text'] }}">{{ $row['value'] }}</span>
                                        </{{ $tag }}>
                                    @endforeach
                                </div>

                                @if ($hiddenRowCount > 0)
                                    <button
                                        type="button"
                                        x-on:click="expanded = !expanded"
                                        class="mt-2 flex items-center gap-1 text-sm font-semibold text-gray-400 hover:text-gold-700"
                                    >
                                        <span x-show="!expanded">{{ __('Show :count more', ['count' => $hiddenRowCount]) }}</span>
                                        <span x-show="expanded">{{ __('Show less') }}</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @php
                // Bar/line chart geometry for the Revenue Trend and
                // Registration Trend widgets below - plain inline SVG (same
                // approach as finance/summary.blade.php's chart), no
                // charting library. Scaled against each series' own max so
                // a quiet month still shows a visible bar instead of 0px.
                $revenueChartMax = $revenueTrend ? max(1, collect($revenueTrend)->max('value')) : 1;
                $revenueBars = $revenueTrend ? collect($revenueTrend)->values()->map(function (array $month, int $i) use ($revenueChartMax) {
                    $barHeight = max(1, (int) round(($month['value'] / $revenueChartMax) * 110));

                    return ['label' => $month['label'], 'month' => $month['month'], 'value' => $month['value'], 'x' => 18 + $i * 66, 'y' => 140 - $barHeight, 'h' => $barHeight];
                }) : collect();

                $registrationChartMax = max(1, collect($registrationTrend)->max('value'));
                $registrationPoints = collect($registrationTrend)->values()->map(function (array $month, int $i) use ($registrationChartMax) {
                    $y = 140 - (int) round(($month['value'] / $registrationChartMax) * 110);

                    return ['label' => $month['label'], 'month' => $month['month'], 'x' => 18 + $i * 66 + 18, 'y' => $y, 'value' => $month['value']];
                });
                $registrationPolyline = $registrationPoints->map(fn (array $p) => "{$p['x']},{$p['y']}")->implode(' ');
                $registrationPolygon = '36,160 '.$registrationPolyline.' '.($registrationPoints->last()['x'] ?? 366).',160';

                // Compact ₦ formatting ("₦1.1M", "₦50K") for the trend
                // charts' axis labels and per-bar value badges - full
                // number_format() with kobo is too wide to fit next to six
                // bars, and real data here is usually well under ₦1M so
                // the K case is the one that actually renders in practice.
                $compactNaira = function (float $value): string {
                    if ($value >= 1_000_000) {
                        return '₦'.rtrim(rtrim(number_format($value / 1_000_000, 1), '0'), '.').'M';
                    }
                    if ($value >= 1_000) {
                        return '₦'.rtrim(rtrim(number_format($value / 1_000, 1), '0'), '.').'K';
                    }

                    return '₦'.number_format($value, 0);
                };

                $trendUpIconPath = 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941';
                $banknotesIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
                $usersGroupIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
                $chartBarIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';

                // iconMeta() returns a color *key* (see ActivityLog::iconMeta()
                // docblock), not classes - this maps each key to an inline
                // bg/text pair readable on the Recent Activity widget's
                // white card, since Tailwind's content scan can't see
                // classes built from PHP strings.
                $activityColorStyles = [
                    'sky' => ['bg' => '#E0F2FE', 'text' => '#0369A1', 'row' => '#F0F9FF', 'edge' => '#38BDF8'],
                    'purple' => ['bg' => '#F3E8FF', 'text' => '#7E22CE', 'row' => '#FAF5FF', 'edge' => '#A855F7'],
                    'red' => ['bg' => '#FEE2E2', 'text' => '#B91C1C', 'row' => '#FEF2F2', 'edge' => '#EF4444'],
                    'green' => ['bg' => '#DCFCE7', 'text' => '#15803D', 'row' => '#F0FDF4', 'edge' => '#22C55E'],
                    'blue' => ['bg' => '#DBEAFE', 'text' => '#1D4ED8', 'row' => '#EFF6FF', 'edge' => '#3B82F6'],
                    'amber' => ['bg' => '#F5E9CF', 'text' => '#845C24', 'row' => '#FBF6EC', 'edge' => '#C9A66B'],
                    'indigo' => ['bg' => '#E0E7FF', 'text' => '#4338CA', 'row' => '#EEF2FF', 'edge' => '#6366F1'],
                    'orange' => ['bg' => '#FFEDD5', 'text' => '#C2410C', 'row' => '#FFF7ED', 'edge' => '#F97316'],
                    'teal' => ['bg' => '#CCFBF1', 'text' => '#0F766E', 'row' => '#F0FDFA', 'edge' => '#14B8A6'],
                    'default' => ['bg' => '#F3F4F6', 'text' => '#4B5563', 'row' => '#F9FAFB', 'edge' => '#9CA3AF'],
                ];
            @endphp

            <div class="flex items-center gap-3 mb-3">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-gold-800">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    {{ __('Trends & Activity') }}
                </span>
                <span class="h-px flex-1 bg-gray-100"></span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                @if ($revenueTrend)
                    <div class="rounded-xl bg-white ring-1 ring-line overflow-hidden">
                        <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-navy-900 via-navy-800 to-navy px-5 py-4">
                            <a href="{{ route('payment-reports.index') }}" class="flex items-center gap-3 min-w-0 group">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-500 text-navy-900">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $trendUpIconPath }}" /></svg>
                                </span>
                                <h3 class="text-base font-bold text-white truncate group-hover:underline">{{ __('Revenue Trend') }}</h3>
                            </a>
                            <span class="shrink-0 inline-flex items-center rounded-full ring-1 ring-gold-400/50 px-3 py-1.5 text-xs font-semibold text-gold-300 whitespace-nowrap">{{ __('Last 6 Months') }}</span>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-5 text-sm text-gray-600">
                                <svg class="h-4 w-4 shrink-0 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                                {{ __('Training income collected') }}
                            </div>

                            <svg viewBox="0 0 400 180" class="w-full" style="max-height: 220px;">
                                <line x1="30" y1="20" x2="400" y2="20" stroke="#E7EAF0" stroke-width="1" />
                                <line x1="30" y1="80" x2="400" y2="80" stroke="#E7EAF0" stroke-width="1" />
                                <line x1="30" y1="140" x2="400" y2="140" stroke="#E7EAF0" stroke-width="1" />
                                <text x="26" y="24" font-size="10" fill="#9CA3AF" text-anchor="end">{{ $compactNaira($revenueChartMax) }}</text>
                                <text x="26" y="84" font-size="10" fill="#9CA3AF" text-anchor="end">{{ $compactNaira($revenueChartMax / 2) }}</text>
                                <text x="26" y="144" font-size="10" fill="#9CA3AF" text-anchor="end">₦0</text>
                                @foreach ($revenueBars as $i => $bar)
                                    @php $badgeY = max(2, $bar['y'] - 20); @endphp
                                    <a href="{{ route('payments.index', ['month' => $bar['month']]) }}" class="cursor-pointer">
                                        <rect x="{{ $bar['x'] - 15 }}" y="0" width="66" height="170" fill="transparent" />
                                        <rect x="{{ $bar['x'] - 5 }}" y="{{ $badgeY }}" width="46" height="16" rx="8" fill="#ffffff" stroke="#E7EAF0" stroke-width="1" />
                                        <text x="{{ $bar['x'] + 18 }}" y="{{ $badgeY + 11 }}" font-size="9.5" font-weight="700" fill="#0B1E3D" text-anchor="middle">{{ $compactNaira($bar['value']) }}</text>
                                        <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="36" height="{{ $bar['h'] }}" rx="6" fill="{{ $i === $revenueBars->count() - 1 ? '#C9A66B' : '#0B1E3D' }}" />
                                        <text x="{{ $bar['x'] + 18 }}" y="156" font-size="11" fill="#7E93B7" text-anchor="middle">{{ $bar['label'] }}</text>
                                    </a>
                                @endforeach
                            </svg>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">
                                <a href="{{ route('payments.index', ['period' => 'month']) }}" class="rounded-xl bg-blue-50 p-4 flex items-center gap-3 hover:bg-blue-100 transition">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ __('This Month') }}</p>
                                        <p class="text-base font-extrabold text-navy-900 truncate">₦{{ number_format(collect($revenueTrend)->last()['value'], 2) }}</p>
                                        @if ($revenueMomChange !== null)
                                            <p class="text-xs font-semibold {{ $revenueMomChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $revenueMomChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($revenueMomChange), 1) }}% {{ __('vs. Last Month') }}
                                            </p>
                                        @endif
                                    </div>
                                </a>
                                <a href="{{ route('payments.index', ['period' => 'last_6_months']) }}" class="rounded-xl bg-gold-50 p-4 flex items-center gap-3 hover:bg-gold-100 transition">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ __('6-Month Total') }}</p>
                                        <p class="text-base font-extrabold text-navy-900 truncate">₦{{ number_format(collect($revenueTrend)->sum('value'), 2) }}</p>
                                        @if ($revenuePeriodChange !== null)
                                            <p class="text-xs font-semibold {{ $revenuePeriodChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $revenuePeriodChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($revenuePeriodChange), 1) }}% {{ __('vs. Previous Period') }}
                                            </p>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="rounded-xl bg-white ring-1 ring-line overflow-hidden @if (! $revenueTrend) lg:col-span-2 @endif">
                    <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-navy-900 via-navy-800 to-navy px-5 py-4">
                        <a href="{{ route('student-registration-report.index') }}" class="flex items-center gap-3 min-w-0 group">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-500 text-navy-900">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersGroupIconPath }}" /></svg>
                            </span>
                            <h3 class="text-base font-bold text-white truncate group-hover:underline">{{ __('Registration Trend') }}</h3>
                        </a>
                        <span class="shrink-0 inline-flex items-center rounded-full ring-1 ring-gold-400/50 px-3 py-1.5 text-xs font-semibold text-gold-300 whitespace-nowrap">{{ __('Last 6 Months') }}</span>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-5 text-sm text-gray-600">
                            <svg class="h-4 w-4 shrink-0 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersGroupIconPath }}" /></svg>
                            {{ __('New students enrolled') }}
                        </div>

                        <svg viewBox="0 0 400 180" class="w-full" style="max-height: 220px;">
                            <line x1="20" y1="20" x2="400" y2="20" stroke="#E7EAF0" stroke-width="1" />
                            <line x1="20" y1="80" x2="400" y2="80" stroke="#E7EAF0" stroke-width="1" />
                            <line x1="20" y1="140" x2="400" y2="140" stroke="#E7EAF0" stroke-width="1" />
                            <text x="16" y="24" font-size="10" fill="#9CA3AF" text-anchor="end">{{ number_format($registrationChartMax) }}</text>
                            <text x="16" y="84" font-size="10" fill="#9CA3AF" text-anchor="end">{{ number_format((int) round($registrationChartMax / 2)) }}</text>
                            <text x="16" y="144" font-size="10" fill="#9CA3AF" text-anchor="end">0</text>
                            <polygon points="{{ $registrationPolygon }}" fill="#ECD6A3" opacity="0.5" />
                            <polyline points="{{ $registrationPolyline }}" fill="none" stroke="#A8762F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            @foreach ($registrationPoints as $i => $point)
                                @php $badgeY = max(2, $point['y'] - 22); @endphp
                                <a href="{{ route('student-registration-report.index', ['month' => $point['month']]) }}" class="cursor-pointer">
                                    <rect x="{{ $point['x'] - 33 }}" y="0" width="66" height="170" fill="transparent" />
                                    <rect x="{{ $point['x'] - 13 }}" y="{{ $badgeY }}" width="26" height="16" rx="8" fill="#0B1E3D" />
                                    <text x="{{ $point['x'] }}" y="{{ $badgeY + 11 }}" font-size="9.5" font-weight="700" fill="#ffffff" text-anchor="middle">{{ $point['value'] }}</text>
                                    <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="{{ $i === $registrationPoints->count() - 1 ? 5.5 : 4.5 }}" fill="{{ $i === $registrationPoints->count() - 1 ? '#0B1E3D' : '#A8762F' }}" @if ($i === $registrationPoints->count() - 1) stroke="#fff" stroke-width="2" @endif />
                                    <text x="{{ $point['x'] }}" y="156" font-size="11" fill="#7E93B7" text-anchor="middle">{{ $point['label'] }}</text>
                                </a>
                            @endforeach
                        </svg>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">
                            <a href="{{ route('student-registration-report.index', ['period' => 'month']) }}" class="rounded-xl bg-blue-50 p-4 flex items-center gap-3 hover:bg-blue-100 transition">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersGroupIconPath }}" /></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ __('This Month') }}</p>
                                    <p class="text-base font-extrabold text-navy-900 truncate">{{ trans_choice(':count student|:count students', collect($registrationTrend)->last()['value'], ['count' => number_format(collect($registrationTrend)->last()['value'])]) }}</p>
                                    @if ($registrationMomChange !== null)
                                        <p class="text-xs font-semibold {{ $registrationMomChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $registrationMomChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($registrationMomChange), 1) }}% {{ __('vs. Last Month') }}
                                        </p>
                                    @endif
                                </div>
                            </a>
                            <a href="{{ route('student-registration-report.index', ['period' => 'last_6_months']) }}" class="rounded-xl bg-gold-50 p-4 flex items-center gap-3 hover:bg-gold-100 transition">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ __('Avg / Month') }}</p>
                                    <p class="text-base font-extrabold text-navy-900 truncate">{{ trans_choice(':count student|:count students', (int) round(collect($registrationTrend)->avg('value')), ['count' => number_format((int) round(collect($registrationTrend)->avg('value')))]) }}</p>
                                    @if ($registrationPeriodChange !== null)
                                        <p class="text-xs font-semibold {{ $registrationPeriodChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $registrationPeriodChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($registrationPeriodChange), 1) }}% {{ __('vs. Previous Period') }}
                                        </p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white ring-1 ring-line p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-navy-900">{{ __('Recent Activity') }}</h3>
                    <a href="{{ route('activity-log.index') }}" class="text-sm font-bold text-gold-700 hover:text-gold-800">{{ __('View all') }}</a>
                </div>
                @if ($recentActivity->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No activity recorded yet.') }}</p>
                @else
                    <div class="space-y-2.5 max-h-[210px] overflow-y-auto pr-1">
                        @foreach ($recentActivity as $log)
                            @php
                                $logMeta = $log->iconMeta();
                                $logColors = $activityColorStyles[$logMeta['color']] ?? $activityColorStyles['default'];
                            @endphp
                            <div class="flex items-start gap-3 rounded-lg border-l-4 p-3" style="background-color: {{ $logColors['row'] }}; border-color: {{ $logColors['edge'] }};">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full" style="background-color: {{ $logColors['bg'] }}; color: {{ $logColors['text'] }};">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $logMeta['icon'] }}" /></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm text-gray-800 leading-snug">{{ $log->description }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->diffForHumans() }}@if ($log->user) &middot; {{ __('by') }} {{ $log->user->name }}@endif</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @foreach ($kpiCards as $card)
                <x-modal name="{{ $card['key'] }}-modal">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __($card['label']) }}</h3>
                        @if ($kpiGroups[$card['key']]->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('Nothing here right now.') }}</p>
                        @else
                            <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                @foreach ($kpiGroups[$card['key']] as $row)
                                    <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                        <div class="min-w-0">
                                            <a href="{{ $row['href'] }}" class="text-gold-600 hover:underline font-medium">{{ $row['name'] }}</a>
                                            @if ($row['meta'])
                                                <span class="text-gray-500"> — {{ $row['meta'] }}</span>
                                            @endif
                                        </div>
                                        @if ($row['detail'])
                                            <span class="text-xs text-gray-500 whitespace-nowrap">{{ $row['detail'] }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="mt-4 text-right">
                            <x-secondary-button x-on:click="$dispatch('close-modal', '{{ $card['key'] }}-modal')">{{ __('Close') }}</x-secondary-button>
                        </div>
                    </div>
                </x-modal>
            @endforeach

            @php
                $academicCapPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
            @endphp

            <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <!-- Decorative diagonal panel (desktop only) -->
                <div class="hidden lg:block absolute inset-y-0 right-0 w-[42%]" style="clip-path: polygon(22% 0, 100% 0, 100% 100%, 0 100%)">
                    <div class="relative h-full w-full bg-gradient-to-br from-gold-400 via-gold-600 to-navy-800 overflow-hidden">
                        <svg class="absolute -right-8 top-1/2 -translate-y-1/2 h-72 w-72 text-black/10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.75">
                            <circle cx="12" cy="12" r="9" />
                            <circle cx="12" cy="12" r="2.5" />
                            <path stroke-linecap="round" d="M12 3v6.5M12 14.5V21M4.2 8l5.3 3M14.5 13l5.3 3M19.8 8l-5.3 3M9.5 13l-5.3 3" />
                        </svg>
                        <svg class="absolute right-8 top-8 h-20 w-20 text-black/25" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapPath }}" /></svg>
                    </div>
                </div>

                <!-- Decorative gold band (mobile/tablet only, since the diagonal panel is hidden below lg) -->
                <div class="lg:hidden relative h-20 bg-gradient-to-r from-gold-400 via-gold-500 to-gold-600 overflow-hidden">
                    <svg class="absolute -right-6 -top-10 h-40 w-40 text-black/10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.75">
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="12" r="2.5" />
                        <path stroke-linecap="round" d="M12 3v6.5M12 14.5V21M4.2 8l5.3 3M14.5 13l5.3 3M19.8 8l-5.3 3M9.5 13l-5.3 3" />
                    </svg>
                    <svg class="absolute right-5 top-1/2 -translate-y-1/2 h-11 w-11 text-black/25" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapPath }}" /></svg>
                </div>

                <div class="relative p-8 lg:pr-[40%]">
                    <a href="{{ route('leads.index', ['status' => 'new']) }}" class="inline-flex items-center gap-3 rounded-xl bg-white ring-1 ring-gold-200 px-4 py-2.5 shadow-sm hover:bg-gold-50 transition mb-6">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gold-50 text-gold-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                        </span>
                        <span class="text-sm font-semibold text-gray-700">{{ __('New Leads') }}</span>
                        <span class="h-6 w-px bg-gold-200"></span>
                        <span class="text-2xl font-black text-gold-500 leading-none">{{ number_format($stats['new_leads']) }}</span>
                    </a>

                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-gray-900">
                        {{ __('Welcome to') }} <span class="text-gold-500">CDSMS</span>
                    </h1>

                    <p class="mt-3 text-gray-600">
                        {{ __('Classic Driving School Management System') }}
                    </p>

                    <div class="mt-8 flex items-center gap-3 max-w-md">
                        <span class="flex-1 border-t-2 border-dotted border-gold-300"></span>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-gold-200 shadow-sm">
                            <svg class="h-6 w-6 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapPath }}" /></svg>
                        </span>
                        <span class="flex-1 border-t-2 border-dotted border-gold-300"></span>
                    </div>

                    <form method="get" action="{{ route('students.index') }}" class="mt-6 flex gap-2 max-w-xl">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <input type="text" name="search" placeholder="{{ __('Search students by name, email, or phone') }}" class="w-full rounded-full border-gray-300 pl-11 focus:border-gold-500 focus:ring-gold-500 shadow-sm">
                        </div>
                        <button type="submit" class="rounded-full bg-navy px-6 py-2 text-sm font-bold text-gold-400 hover:bg-gray-800 transition">{{ __('Search') }}</button>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4 mt-8 mb-2">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500">{{ __('Needs Attention Today') }}</h2>
            </div>

            @php
                $operationIcons = [
                    'pending_approvals' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                    'students_trained' => 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
                    'instructors_active' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z',
                    'payments_received_today' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
                    'payments_pending_count' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z',
                    'approaching_completion' => 'M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5',
                    'locked_students' => 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z',
                ];

                // Light-card palette (bg tint / left-edge border / ring / icon
                // chip / value text) matching the Service Processing cards
                // further down the page - this section used to be a dark
                // navy panel with light text, now it's styled the same way
                // as the rest of the dashboard's status cards.
                $operationColors = [
                    'indigo' => ['bg' => 'bg-indigo-50', 'edge' => 'border-indigo-500', 'ring' => 'ring-indigo-100', 'icon' => 'bg-indigo-100 text-indigo-700', 'value' => 'text-indigo-700'],
                    'blue' => ['bg' => 'bg-blue-50', 'edge' => 'border-blue-500', 'ring' => 'ring-blue-100', 'icon' => 'bg-blue-100 text-blue-700', 'value' => 'text-blue-700'],
                    'green' => ['bg' => 'bg-green-50', 'edge' => 'border-green-500', 'ring' => 'ring-green-100', 'icon' => 'bg-green-100 text-green-700', 'value' => 'text-green-700'],
                    'orange' => ['bg' => 'bg-orange-50', 'edge' => 'border-orange-500', 'ring' => 'ring-orange-100', 'icon' => 'bg-orange-100 text-orange-700', 'value' => 'text-orange-700'],
                    'sky' => ['bg' => 'bg-sky-50', 'edge' => 'border-sky-500', 'ring' => 'ring-sky-100', 'icon' => 'bg-sky-100 text-sky-700', 'value' => 'text-sky-700'],
                    'purple' => ['bg' => 'bg-purple-50', 'edge' => 'border-purple-500', 'ring' => 'ring-purple-100', 'icon' => 'bg-purple-100 text-purple-700', 'value' => 'text-purple-700'],
                    'red' => ['bg' => 'bg-red-50', 'edge' => 'border-red-500', 'ring' => 'ring-red-100', 'icon' => 'bg-red-100 text-red-700', 'value' => 'text-red-700', 'dot' => 'bg-red-500'],
                    'amber' => ['bg' => 'bg-gold-50', 'edge' => 'border-gold-400', 'ring' => 'ring-gold-200', 'icon' => 'bg-gold-100 text-gold-700', 'value' => 'text-gold-700', 'dot' => 'bg-gold-500'],
                    'emerald' => ['bg' => 'bg-emerald-50', 'edge' => 'border-emerald-500', 'ring' => 'ring-emerald-100', 'icon' => 'bg-emerald-100 text-emerald-700', 'value' => 'text-emerald-700'],
                ];

                $operationRows = collect([
                    [
                        'key' => 'pending_approvals', 'show' => auth()->user()->isDirector(),
                        'label' => 'Approval(s) Pending', 'description' => 'Applications awaiting approval',
                        'value' => number_format($todaysOperations['pending_approvals']),
                        'state' => $todaysOperations['pending_approvals'] > 0 ? 'alert' : 'ok', 'color' => 'indigo',
                        'href' => route('approvals.index'),
                    ],
                    [
                        'key' => 'students_trained', 'show' => true,
                        'label' => 'Student(s) Trained Today', 'description' => 'Students who completed training',
                        'value' => number_format($todaysOperations['students_trained']),
                        'state' => 'ok', 'color' => 'blue',
                        'href' => route('training-report.index', ['period' => 'today']),
                    ],
                    [
                        'key' => 'instructors_active', 'show' => true,
                        'label' => 'Instructor(s) Active Today', 'description' => 'Instructors who are actively training',
                        'value' => number_format($todaysOperations['instructors_active']),
                        'state' => 'ok', 'color' => 'orange',
                        'href' => route('instructor-activity-report.index', ['period' => 'today']),
                    ],
                    [
                        'key' => 'payments_pending_count', 'show' => auth()->user()->isDirector(),
                        'label' => 'Payment(s) Pending', 'description' => 'Enrollments with an outstanding balance',
                        'value' => number_format($todaysOperations['payments_pending_count']),
                        'state' => $todaysOperations['payments_pending_count'] > 0 ? 'alert' : 'ok', 'color' => 'red',
                        'href' => '#outstanding-payments',
                    ],
                    [
                        'key' => 'approaching_completion', 'show' => true,
                        'label' => 'Approaching Completion', 'description' => 'Students nearing their training-day limit',
                        'value' => number_format($todaysOperations['approaching_completion']),
                        'state' => $todaysOperations['approaching_completion'] > 0 ? 'warn' : 'ok', 'color' => 'amber',
                        'modal' => $approachingCompletionEnrollments->isNotEmpty() ? 'approaching-completion-modal' : null,
                    ],
                    [
                        'key' => 'locked_students', 'show' => true,
                        'label' => 'Student(s) Locked', 'description' => 'Students currently locked out',
                        'value' => number_format($todaysOperations['locked_students']),
                        'state' => $todaysOperations['locked_students'] > 0 ? 'alert' : 'ok', 'color' => 'purple',
                        'href' => '#locked-students',
                    ],
                    [
                        'key' => 'payments_received_today', 'show' => true, 'highlight' => true,
                        'label' => 'Revenue Today', 'description' => 'Total revenue generated today',
                        'value' => '₦'.number_format($todaysOperations['payments_received_today'], 2),
                        'state' => 'ok', 'color' => 'emerald',
                        'modal' => 'todays-payments-modal',
                    ],
                ])->filter(fn (array $row) => $row['show'])->values();

                // The bento layout below gives Revenue Today a large hero cell
                // for a Director, and puts the two attention-needing metrics
                // in medium cards - a secretary still sees Revenue Today (it's
                // just today's figure, not a week/month/all-time total), but
                // as a small supporting tile rather than the hero, since the
                // pending-payments count it'd otherwise pair with stays
                // Director-only.
                $heroKey = auth()->user()->isDirector() ? 'payments_received_today' : 'students_trained';
                $heroRow = $operationRows->firstWhere('key', $heroKey);
                $midKeys = auth()->user()->isDirector()
                    ? ['payments_pending_count', 'approaching_completion']
                    : ['approaching_completion', 'locked_students'];
                $midRows = $operationRows->whereIn('key', $midKeys)->values();
                $smallRows = $operationRows->reject(
                    fn (array $row) => $row['key'] === $heroKey || in_array($row['key'], $midKeys, true)
                )->values();

                $operationAccent = fn (array $row) => $operationColors[$row['state'] === 'alert' ? 'red' : ($row['state'] === 'warn' ? 'amber' : $row['color'])];
                $operationTag = fn (array $row) => ! empty($row['modal']) ? 'button' : (array_key_exists('modal', $row) ? 'div' : 'a');
            @endphp

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mb-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-5">
                    <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 13.5 3l-1.5 7.5h8.25L10.5 21l1.5-7.5H3.75Z" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-bold text-navy-900">{{ __("Today's Operations") }}</h3>
                            <p class="text-sm font-medium text-gray-500">{{ __('Real-time overview of key activities') }}</p>
                        </div>
                    </div>
                    <div
                        x-data="{
                            now: new Date(),
                            months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                            get dateLabel() {
                                return this.months[this.now.getMonth()] + ' ' + this.now.getDate() + ', ' + this.now.getFullYear();
                            },
                            get timeLabel() {
                                let hours = this.now.getHours();
                                const minutes = String(this.now.getMinutes()).padStart(2, '0');
                                const suffix = hours >= 12 ? 'PM' : 'AM';
                                hours = hours % 12 || 12;
                                return String(hours).padStart(2, '0') + ':' + minutes + ' ' + suffix;
                            },
                        }"
                        x-init="setInterval(() => now = new Date(), 1000)"
                        class="flex items-center gap-2 pt-1 text-xs font-semibold uppercase tracking-wider text-gray-500"
                    >
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500 animate-pulse"></span>
                        <span x-text="dateLabel">{{ now()->format('l, M j, Y') }}</span>
                        <span class="text-gray-300">&middot;</span>
                        <span x-text="timeLabel">{{ now()->format('h:i A') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 lg:grid-rows-2 gap-3 mt-6">
                    @php $heroAccent = $operationColors['emerald']; $heroTag = $operationTag($heroRow); @endphp
                    <{{ $heroTag }}
                        @if ($heroTag === 'a') href="{{ $heroRow['href'] }}" @endif
                        @if ($heroTag === 'button') type="button" x-data x-on:click="$dispatch('open-modal', '{{ $heroRow['modal'] }}')" @endif
                        class="group relative flex flex-col justify-between overflow-hidden rounded-xl {{ $heroAccent['bg'] }} border-l-4 {{ $heroAccent['edge'] }} p-5 text-left ring-1 {{ $heroAccent['ring'] }} transition hover:shadow-md sm:col-span-2 lg:row-span-2"
                    >
                        {{-- Emitted before the label row so the amount precedes the label in the
                             page source (screen readers / text search read amount-then-label),
                             then repositioned visually above/below via flex `order`. --}}
                        <p class="order-2 mt-3 text-3xl font-extrabold whitespace-nowrap {{ $heroAccent['value'] }}"><x-naira-value :value="$heroRow['value']" /></p>

                        <div class="order-1 flex items-center gap-2.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $heroAccent['icon'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $operationIcons[$heroRow['key']] }}" /></svg>
                            </span>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($heroRow['label']) }}</p>
                        </div>

                        <p class="order-3 mt-2 text-xs font-medium text-gray-500">{{ __($heroRow['description']) }}</p>
                    </{{ $heroTag }}>

                    @foreach ($midRows as $row)
                        @php $accent = $operationAccent($row); $tag = $operationTag($row); @endphp
                        <{{ $tag }}
                            @if ($tag === 'a') href="{{ $row['href'] }}" @endif
                            @if ($tag === 'button') type="button" x-data x-on:click="$dispatch('open-modal', '{{ $row['modal'] }}')" @endif
                            class="flex items-center gap-3 rounded-xl {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} p-4 text-left ring-1 {{ $accent['ring'] }} transition hover:shadow-md sm:col-span-2"
                        >
                            <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['icon'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $operationIcons[$row['key']] }}" /></svg>
                                @if ($row['state'] !== 'ok')
                                    <span class="absolute -top-1 -right-1 h-2.5 w-2.5 rounded-full {{ $accent['dot'] }} ring-2 ring-white animate-pulse"></span>
                                @endif
                            </span>
                            <div class="flex min-w-0 flex-col">
                                <p class="order-2 text-xl font-bold whitespace-nowrap {{ $accent['value'] }}">{{ $row['value'] }}</p>
                                <p class="order-1 truncate text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($row['label']) }}</p>
                            </div>
                        </{{ $tag }}>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3">
                    @foreach ($smallRows as $row)
                        @php $accent = $operationAccent($row); $tag = $operationTag($row); @endphp
                        <{{ $tag }}
                            @if ($tag === 'a') href="{{ $row['href'] }}" @endif
                            @if ($tag === 'button') type="button" x-data x-on:click="$dispatch('open-modal', '{{ $row['modal'] }}')" @endif
                            class="flex flex-col text-left rounded-lg {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} p-3 ring-1 {{ $accent['ring'] }} transition hover:shadow-md"
                        >
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md {{ $accent['icon'] }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $operationIcons[$row['key']] }}" /></svg>
                            </span>
                            <p class="mt-2 text-lg font-bold whitespace-nowrap {{ $accent['value'] }}">{{ $row['value'] }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold uppercase tracking-wide leading-tight text-gray-600">{{ __($row['label']) }}</p>
                        </{{ $tag }}>
                    @endforeach
                </div>
            </div>

            @php
                $usersIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
            @endphp

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-bold text-navy-900">{{ __("Today's Attendance") }}</h3>
                            <p class="text-sm font-medium text-gray-500">{{ __('See how many students are present and absent today.') }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-gold-50 ring-1 ring-gold-200 px-4 py-2 text-sm font-semibold text-navy-900">
                        <svg class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        {{ now()->format('l, M j, Y') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                    @php $presentColor = $tileColor('emerald'); $absentColor = $tileColor('red'); @endphp
                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'present-today-modal')" class="flex flex-col text-left {{ $presentColor['bg'] }} border-l-4 {{ $presentColor['edge'] }} rounded-lg p-4 ring-1 {{ $presentColor['ring'] }} transition hover:shadow-md">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $presentColor['chip'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                            </span>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __('Present') }}</p>
                        </div>

                        <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $presentColor['text'] }}">{{ $presentToday->count() }}</p>

                        <p class="mt-1 text-xs font-medium text-gray-500">{{ __('Click to view names') }}</p>
                    </button>

                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'absent-today-modal')" class="flex flex-col text-left {{ $absentColor['bg'] }} border-l-4 {{ $absentColor['edge'] }} rounded-lg p-4 ring-1 {{ $absentColor['ring'] }} transition hover:shadow-md">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $absentColor['chip'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                            </span>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __('Absent') }}</p>
                        </div>

                        <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $absentColor['text'] }}">{{ $absentToday->count() }}</p>

                        <p class="mt-1 text-xs font-medium text-gray-500">{{ __('Click to view names') }}</p>
                    </button>
                </div>
            </div>

            <x-modal name="present-today-modal">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">🟢 {{ __('Students Present Today') }}</h3>
                    @if ($presentToday->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('No one has checked in yet today.') }}</p>
                    @else
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($presentToday as $attendance)
                                <div class="py-2.5 text-sm">
                                    <div class="flex items-center justify-between gap-4">
                                        <a href="{{ route('students.show', $attendance->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $attendance->student->name }}</a>
                                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ __('Checked in') }}: {{ $attendance->created_at->format('g:i A') }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $attendance->course->name }}
                                        · {{ $attendance->type ? ucfirst($attendance->type) : '—' }} {{ __('Training') }}
                                        · {{ __('Instructor') }}: {{ $attendance->instructor->name ?? '—' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-4 text-right">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'present-today-modal')">{{ __('Close') }}</x-secondary-button>
                    </div>
                </div>
            </x-modal>

            <x-modal name="absent-today-modal">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">🔴 {{ __('Students Absent Today') }}</h3>
                    @if ($absentToday->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Everyone expected today has checked in.') }}</p>
                    @else
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($absentToday as $enrollment)
                                <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                    <div>
                                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                        <span class="text-gray-500"> — {{ $enrollment->course->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-4 text-right">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'absent-today-modal')">{{ __('Close') }}</x-secondary-button>
                    </div>
                </div>
            </x-modal>

            @php
                // The "Upcoming" card below is a per-student balance/due-date
                // list - Director-only, same as every other individual
                // student balance on this page. "Locked" stays visible to a
                // secretary (they need to know who to redirect to the
                // Director), just without the ₦ figure in its modal.
                $showUpcomingPaymentsCard = auth()->user()->isDirector() && $upcomingPayments->isNotEmpty();
            @endphp
            @if ($showUpcomingPaymentsCard || $lockedEnrollments->isNotEmpty())
                @php
                    $walletIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
                    $arrowRightIconPath = 'M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3';
                @endphp
                <div id="outstanding-payments" class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-6 sm:p-8 mt-6">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>

                    <div class="relative flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-100 text-gold-700 ring-1 ring-gold-200">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-xl font-bold text-navy-900">{{ __('Outstanding Payments') }}</h3>
                            <p class="text-sm text-gray-500">{{ __('Students with upcoming payments due.') }}</p>
                        </div>
                    </div>

                    <div class="relative grid grid-cols-1 {{ $showUpcomingPaymentsCard && $lockedEnrollments->isNotEmpty() ? 'sm:grid-cols-2' : '' }} gap-4 mt-6">
                        @if ($showUpcomingPaymentsCard)
                            <div class="relative overflow-hidden rounded-2xl bg-gold-50 border-l-4 border-gold-500 ring-1 ring-gold-100 p-6">
                                <svg class="pointer-events-none absolute -right-6 -bottom-6 h-32 w-32 text-gold-200/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $walletIconPath }}" /></svg>
                                <div class="relative">
                                    <p class="text-xs font-bold uppercase tracking-widest text-gold-700">{{ __('Upcoming') }}</p>
                                    <p class="mt-2 text-4xl font-extrabold text-gold-700">{{ $upcomingPayments->count() }}</p>
                                    <p class="mt-1 text-sm text-gray-600">{{ trans_choice('{1} student with payment due soon|[2,*] :count students with payment due soon', $upcomingPayments->count(), ['count' => $upcomingPayments->count()]) }}</p>
                                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'upcoming-payments-modal')" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white ring-1 ring-gold-300 px-4 py-2 text-sm font-semibold text-gold-800 hover:bg-gold-100 transition">
                                        {{ __('Click to view names') }}
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowRightIconPath }}" /></svg>
                                    </button>
                                </div>
                            </div>
                        @endif

                        @if ($lockedEnrollments->isNotEmpty())
                            <div id="locked-students" class="relative overflow-hidden rounded-2xl bg-red-50 border-l-4 border-red-500 ring-1 ring-red-100 p-6">
                                <svg class="pointer-events-none absolute -right-6 -bottom-6 h-32 w-32 text-red-200/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                <div class="relative">
                                    <p class="text-xs font-bold uppercase tracking-widest text-red-700">{{ __('Locked') }}</p>
                                    <p class="mt-2 text-4xl font-extrabold text-red-700">{{ $lockedEnrollments->count() }}</p>
                                    <p class="mt-1 text-sm text-gray-600">{{ trans_choice('{1} student currently locked out|[2,*] :count students currently locked out', $lockedEnrollments->count(), ['count' => $lockedEnrollments->count()]) }}</p>
                                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'locked-students-modal')" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white ring-1 ring-red-300 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-100 transition">
                                        {{ __('Click to view names') }}
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrowRightIconPath }}" /></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($showUpcomingPaymentsCard)
                    <x-modal name="upcoming-payments-modal">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">🟠 {{ __('Upcoming Payments') }}</h3>
                            <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                @foreach ($upcomingPayments as $enrollment)
                                    <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                        <div>
                                            <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                            <span class="text-gray-500"> — {{ $enrollment->course->name }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500 whitespace-nowrap">₦{{ number_format($enrollment->balance(), 2) }} · {{ optional($enrollment->due_date)->format('l, M j, Y') ?? '—' }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 text-right">
                                <x-secondary-button x-on:click="$dispatch('close-modal', 'upcoming-payments-modal')">{{ __('Close') }}</x-secondary-button>
                            </div>
                        </div>
                    </x-modal>
                @endif

                @if ($lockedEnrollments->isNotEmpty())
                    {{-- Combined view for the "at a glance" locked-count card
                    above, which deliberately totals every lock reason - the
                    hero tiles each get their own modal below, scoped to just
                    the reason they're about. --}}
                    <x-modal name="locked-students-modal">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">🔒 {{ __('Locked Students') }}</h3>
                            <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                @include('partials.dashboard.locked-enrollments-list', ['enrollments' => $lockedEnrollments])
                            </div>
                            <div class="mt-4 text-right">
                                <x-secondary-button x-on:click="$dispatch('close-modal', 'locked-students-modal')">{{ __('Close') }}</x-secondary-button>
                            </div>
                        </div>
                    </x-modal>
                @endif

                {{-- Not Director-gated, matching the Locked Balance tile
                itself - everyone who can see the tile can open this. --}}
                <x-modal name="locked-balance-modal">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">🔒 {{ __('Locked Balance') }}</h3>
                        @if ($lockedForBalanceEnrollments->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('No students locked out for balance.') }}</p>
                        @else
                            <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                @include('partials.dashboard.locked-enrollments-list', ['enrollments' => $lockedForBalanceEnrollments])
                            </div>
                        @endif
                        <div class="mt-4 text-right">
                            <x-secondary-button x-on:click="$dispatch('close-modal', 'locked-balance-modal')">{{ __('Close') }}</x-secondary-button>
                        </div>
                    </div>
                </x-modal>

                {{-- Not Director-gated, matching the Training Expired tile
                itself - everyone who can see the tile can open this. --}}
                <x-modal name="training-expired-modal">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">⏰ {{ __('Training Expired') }}</h3>
                        @if ($trainingExpiredEnrollments->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('No students past the training period.') }}</p>
                        @else
                            <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                @include('partials.dashboard.locked-enrollments-list', ['enrollments' => $trainingExpiredEnrollments])
                            </div>
                        @endif
                        <div class="mt-4 text-right">
                            <x-secondary-button x-on:click="$dispatch('close-modal', 'training-expired-modal')">{{ __('Close') }}</x-secondary-button>
                        </div>
                    </div>
                </x-modal>
            @endif

            <x-modal name="todays-payments-modal">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">💰 {{ __('Revenue Today') }}</h3>
                    @if ($todaysPayments->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('No payments have been recorded today yet.') }}</p>
                    @else
                        <p class="text-xs text-gray-500 mb-3">{{ __(':count payment(s) recorded today', ['count' => $todaysPayments->count()]) }}</p>
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($todaysPayments as $payment)
                                <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                    <div class="min-w-0">
                                        {{-- Corporate Invoicing is Director-only, so a
                                        secretary can't follow that link - show the
                                        company name as plain text for them instead. --}}
                                        @if ($payment['type'] === 'corporate' && ! auth()->user()->isDirector())
                                            <span class="font-medium text-gray-800">{{ $payment['name'] }}</span>
                                        @else
                                            <a href="{{ $payment['href'] }}" class="text-gold-600 hover:underline font-medium">{{ $payment['name'] }}</a>
                                        @endif
                                        <p class="text-xs text-gray-500 truncate">{{ $payment['detail'] }}</p>
                                    </div>
                                    <div class="whitespace-nowrap font-bold text-gray-800">₦{{ number_format($payment['amount'], 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-4 text-right">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'todays-payments-modal')">{{ __('Close') }}</x-secondary-button>
                    </div>
                </div>
            </x-modal>

            @if ($approachingCompletionEnrollments->isNotEmpty())
                <x-modal name="approaching-completion-modal">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">⏳ {{ __('Approaching Completion') }}</h3>
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($approachingCompletionEnrollments as $enrollment)
                                <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                    <div>
                                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                        <span class="text-gray-500"> — {{ $enrollment->course->name }}</span>
                                    </div>
                                    <div class="whitespace-nowrap text-gray-500">
                                        {{ trans_choice('{1} :count training day remaining|[2,*] :count training days remaining', $enrollment->remainingDays, ['count' => $enrollment->remainingDays]) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 text-right">
                            <x-secondary-button x-on:click="$dispatch('close-modal', 'approaching-completion-modal')">{{ __('Close') }}</x-secondary-button>
                        </div>
                    </div>
                </x-modal>
            @endif

            @if ($atRiskEnrollments->isNotEmpty())
                @php
                    $warningTriangleIconPath = 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z';
                    $bellIconPath = 'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0';
                @endphp
                <div id="at-risk-students" class="bg-white shadow-sm ring-1 ring-red-200 rounded-xl p-6 sm:p-8 mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-navy text-red-400">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $warningTriangleIconPath }}" /></svg>
                            </span>
                            <h3 class="text-xl font-bold text-gray-900">{{ __('At-Risk Students') }}</h3>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 ring-1 ring-red-200 px-4 py-2 text-sm font-semibold text-red-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" /></svg>
                            {{ $atRiskEnrollments->count() }} {{ __('Flagged') }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 max-w-3xl">{{ __('Active students who still owe money and are also showing early signs of dropping out (no training in a while) or defaulting (balance due soon) — a proactive watchlist for follow-up before it locks the enrollment on its own.') }}</p>

                        <div class="overflow-hidden rounded-xl ring-1 ring-gray-200">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-navy">
                                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                            <th class="py-3 pl-4 pr-4">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                                                    {{ __('Student') }}
                                                </span>
                                            </th>
                                            <th class="py-3 pr-4">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.25c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                                                    {{ __('Course') }}
                                                </span>
                                            </th>
                                            <th class="py-3 pr-4">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                                                    {{ __('Risk') }}
                                                </span>
                                            </th>
                                            <th class="py-3 pr-4">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                                    {{ __('Reason(s)') }}
                                                </span>
                                            </th>
                                            <th class="py-3 pr-4"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 bg-white">
                                        @foreach ($atRiskEnrollments as $enrollment)
                                            @php $riskInitials = collect(explode(' ', $enrollment->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''); @endphp
                                            <tr class="hover:bg-red-50/40 transition">
                                                <td class="py-3 pl-4 pr-4">
                                                    <div class="flex items-center gap-3">
                                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-100 text-xs font-bold text-red-700">{{ $riskInitials }}</span>
                                                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="font-semibold text-gray-900 hover:text-gold-600">{{ $enrollment->student->name }}</a>
                                                    </div>
                                                </td>
                                                <td class="py-3 pr-4 text-gray-600">{{ $enrollment->course->name }}</td>
                                                <td class="py-3 pr-4">
                                                    <x-badge :color="$enrollment->riskLevel() === 'high' ? 'red' : 'amber'">{{ __(ucfirst($enrollment->riskLevel())) }}</x-badge>
                                                </td>
                                                <td class="py-3 pr-4 text-gray-600">{{ implode(' · ', $enrollment->riskReasons()) }}</td>
                                                <td class="py-3 pr-4 text-right">
                                                    <a href="{{ route('students.show', $enrollment->student_id) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-gold-600 hover:underline whitespace-nowrap">
                                                        {{ __('View Student') }}
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-4 rounded-xl bg-red-50 ring-1 ring-red-200 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $bellIconPath }}" /></svg>
                            </span>
                            <div class="min-w-[16rem] flex-1">
                                <p class="text-sm font-bold text-red-700">{{ __('Needs attention') }}</p>
                                <p class="text-xs text-red-600">{{ trans_choice('{1} Follow up with this student to prevent dropout and ensure timely payment.|[2,*] Follow up with these students to prevent dropout and ensure timely payment.', $atRiskEnrollments->count()) }}</p>
                            </div>
                        </div>
                </div>
            @endif

            @if (auth()->user()->isDirector() && $revenueLeakage->isNotEmpty())
                @php
                    $leakageIconPath = 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941';
                @endphp
                <div id="revenue-leakage" class="bg-white shadow-sm ring-1 ring-gold-200 rounded-xl p-8 mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-navy text-gold-400">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $leakageIconPath }}" /></svg>
                            </span>
                            <h3 class="text-xl font-bold text-gray-900">{{ __('Revenue Leakage') }}</h3>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 ring-1 ring-red-200 px-4 py-2 text-sm font-semibold text-red-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $leakageIconPath }}" /></svg>
                            ₦{{ number_format($revenueLeakage->sum('balance'), 2) }} {{ __('Uncollected') }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 max-w-3xl">{{ __('Certificate fees on completed enrollments, and services already delivered, that are still unpaid — the work is done, so nothing will prompt collection unless staff act on it.') }}</p>

                    <div class="overflow-hidden rounded-xl ring-1 ring-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-navy">
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                        <th class="py-3 pl-4 pr-4">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                                                {{ __('Student') }}
                                            </span>
                                        </th>
                                        <th class="py-3 pr-4">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0" /></svg>
                                                {{ __('Item') }}
                                            </span>
                                        </th>
                                        <th class="py-3 pr-4">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z" /></svg>
                                                {{ __('Balance') }}
                                            </span>
                                        </th>
                                        <th class="py-3 pr-4">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                                {{ __('Delivered') }}
                                            </span>
                                        </th>
                                        <th class="py-3 pr-4"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($revenueLeakage as $leak)
                                        @php $leakInitials = collect(explode(' ', $leak['student']->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''); @endphp
                                        <tr>
                                            <td class="py-3 pl-4 pr-4">
                                                <div class="flex items-center gap-3">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold-100 text-xs font-bold text-gold-800">{{ $leakInitials }}</span>
                                                    <a href="{{ route('students.show', $leak['student']->id) }}" class="font-semibold text-gray-900 hover:text-gold-600">{{ $leak['student']->name }}</a>
                                                </div>
                                            </td>
                                            <td class="py-3 pr-4 text-gray-600">{{ $leak['label'] }}</td>
                                            <td class="py-3 pr-4 font-semibold text-gray-900">₦{{ number_format($leak['balance'], 2) }}</td>
                                            <td class="py-3 pr-4 text-gray-600">{{ $leak['since']->diffForHumans() }}</td>
                                            <td class="py-3 pr-4 text-right">
                                                <a href="{{ route('students.show', $leak['student']->id) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-gold-600 hover:underline whitespace-nowrap">
                                                    {{ __('View Student') }}
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-4 rounded-xl bg-red-50 ring-1 ring-red-200 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                        </span>
                        <div class="min-w-[16rem] flex-1">
                            <p class="text-sm font-bold text-red-700">{{ __('Needs collection') }}</p>
                            <p class="text-xs text-red-600">{{ __('The work is already delivered — follow up with these students so the revenue isn\'t forgotten.') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <x-modal name="upgrade-eligible-modal">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">🎓 {{ __('Eligible for Upgrade') }}</h3>
                    @if ($upgradeEligible->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Nothing here right now.') }}</p>
                    @else
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($upgradeEligible as $enrollment)
                                <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                    <div>
                                        @if ($enrollment->canUpgrade() && auth()->user()->isDirector())
                                            <a href="{{ route('enrollments.upgrade.create', $enrollment->id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                        @else
                                            <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                        @endif
                                        <span class="text-gray-500"> — {{ $enrollment->course->duration_weeks }} {{ __('Weeks') }}</span>
                                    </div>
                                    <span class="text-xs whitespace-nowrap {{ $enrollment->upgradeDaysRemaining() > 0 ? 'text-gold-600' : 'text-red-600 font-semibold' }}">
                                        @if ($enrollment->upgradeDaysRemaining() > 0)
                                            {{ $enrollment->upgradeDaysRemaining() }} {{ __('day(s) left') }}
                                        @else
                                            ⚠️ {{ __('Closes today') }}
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-4 text-right">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'upgrade-eligible-modal')">{{ __('Close') }}</x-secondary-button>
                    </div>
                </div>
            </x-modal>

            <x-modal name="upgrade-closed-modal">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">⛔ {{ __('Upgrade Window Closed') }}</h3>
                    @if ($upgradeClosed->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('Nothing here right now.') }}</p>
                    @else
                        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                            @foreach ($upgradeClosed as $enrollment)
                                <div class="py-2.5 text-sm">
                                    <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                    <span class="text-gray-500"> — {{ $enrollment->course->duration_weeks }} {{ __('Weeks') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-4 text-right">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'upgrade-closed-modal')">{{ __('Close') }}</x-secondary-button>
                    </div>
                </div>
            </x-modal>

            <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4 mt-8 mb-2">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500">{{ __('Detailed Breakdown') }}</h2>
            </div>

            @php
                $periodIllustration = [
                    'today' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
                    'week' => 'M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941',
                    'month' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
                    'year' => 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.563.563 0 0 0-.586 0L6.982 21.14a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z',
                ];
            @endphp

            @php
                $newStudentsColorKeys = ['today' => 'violet', 'week' => 'green', 'month' => 'amber', 'year' => 'blue'];
                $newStudentIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
            @endphp

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-8">
                <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-bold text-navy-900">{{ __('New Students') }}</h3>
                        <p class="text-sm font-medium text-gray-500">{{ __('Track new student registrations') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                    {{-- "This Month" is skipped here - it already has its own row in the
                         At a Glance Students tile, linking to the same report period. --}}
                    @foreach (['today' => 'Today', 'week' => 'This Week', 'year' => 'This Year'] as $period => $periodLabel)
                        @php $accent = $tileColor($newStudentsColorKeys[$period]); @endphp
                        <a href="{{ route('student-registration-report.index', ['period' => $period]) }}" class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $newStudentIconPath }}" /></svg>
                                </span>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($periodLabel) }}</p>
                            </div>

                            <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $accent['text'] }}">{{ number_format($newStudentTotals[$period]) }}</p>

                            <p class="mt-1 text-xs font-medium text-gray-500">{{ __('New students registered :period', ['period' => strtolower($periodLabel)]) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            @php
                $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';

                $periodColorKeys = ['today' => 'violet', 'week' => 'green', 'month' => 'amber', 'year' => 'blue'];

                $allPeriodLabels = ['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'];

                $periodTables = [
                    [
                        'title' => 'Training Statistics', 'subtitle' => 'Overview of student training performance',
                        'headerIcon' => 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5',
                        'countLabel' => 'Students Trained', 'route' => 'training-report.index', 'rowIcon' => $calendarIconPath, 'stats' => $trainingStats,
                        'describe' => fn (string $periodLabel) => __('Total students trained :period', ['period' => strtolower($periodLabel)]),
                        // "Today" is skipped here - it already has its own row (as a
                        // modal) in the At a Glance Training & Operations tile.
                        'periods' => ['week', 'month', 'year'],
                    ],
                ];
            @endphp

            @foreach ($periodTables as $table)
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-6">
                    <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $table['headerIcon'] }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-bold text-navy-900">{{ __($table['title']) }}</h3>
                            <p class="text-sm font-medium text-gray-500">{{ __($table['subtitle']) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                        @foreach (array_intersect_key($allPeriodLabels, array_flip($table['periods'])) as $period => $periodLabel)
                            @php $accent = $tileColor($periodColorKeys[$period]); @endphp
                            <a href="{{ route($table['route'], ['period' => $period]) }}" class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $table['rowIcon'] }}" /></svg>
                                    </span>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($periodLabel) }}</p>
                                </div>

                                <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $accent['text'] }}">{{ number_format($table['stats'][$period]) }}</p>

                                <p class="mt-1 text-xs font-medium text-gray-500">{{ $table['describe']($periodLabel) }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if ($paymentTotals)
                @php
                    $paymentColorKeys = ['week' => 'amber', 'month' => 'green', 'all_time' => 'violet'];
                    $paymentPeriodIcon = [
                        'week' => $periodIllustration['month'],
                        'month' => $periodIllustration['month'],
                        'all_time' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    ];
                @endphp

                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-8">
                    <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-bold text-navy-900">{{ __('Total Payments') }}</h3>
                            <p class="text-sm font-medium text-gray-500">{{ __('Overview of all payments received') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                        @foreach (['week' => 'This Week', 'month' => 'This Month', 'all_time' => 'All Time'] as $period => $periodLabel)
                            @php $accent = $tileColor($paymentColorKeys[$period]); @endphp
                            <a href="{{ route('payments.index', ['period' => $period]) }}" class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $paymentPeriodIcon[$period] }}" /></svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($periodLabel) }}</p>
                                        @if (isset($paymentPeriodRanges[$period]))
                                            <p class="text-[11px] font-medium text-gray-400">{{ $paymentPeriodRanges[$period] }}</p>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $accent['text'] }}">₦{{ number_format($paymentTotals[$period], 2) }}</p>

                                <p class="mt-1 text-xs font-medium text-gray-500">{{ __('Total payments received') }}</p>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-xl bg-gray-50 ring-1 ring-gray-200 p-5">
                        <div class="flex flex-col sm:flex-row items-stretch gap-4 sm:gap-0 divide-y sm:divide-y-0 sm:divide-x divide-gray-200">
                            <a href="{{ route('payment-reports.index') }}" class="flex items-center gap-3 sm:pr-6 hover:opacity-80 transition">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-100 text-gold-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold uppercase tracking-wide text-gold-700">{{ __('Payments Summary') }}</p>
                                    <p class="text-sm font-medium text-gray-600">{{ __('All amounts are in Nigerian Naira (₦) — view the full financial reports') }}</p>
                                </div>
                            </a>
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'payment-security-modal')" class="flex items-center gap-3 pt-4 sm:pt-0 sm:pl-6 text-left hover:opacity-80 transition">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-50 text-navy-800">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-navy-900">{{ __('Secure & Verified') }}</p>
                                    <p class="text-sm font-medium text-gray-600">{{ __('All transactions are secure and verified') }}</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <x-modal name="payment-security-modal">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">🛡️ {{ __('Secure & Verified') }}</h3>
                        <p class="text-sm text-gray-600 mb-4">{{ __('What keeps every payment on this dashboard accurate and accountable:') }}</p>
                        <ul class="space-y-3 text-sm text-gray-700">
                            <li class="flex gap-2">
                                <span class="text-green-600">✓</span>
                                <span>{{ __('Every payment is stamped with the staff member who recorded it and a unique receipt number.') }}</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="text-green-600">✓</span>
                                <span>{{ __('A payment can only be reversed by a director or admin, and requires a reason on record.') }}</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="text-green-600">✓</span>
                                <span>{{ __('Any correction to how a payment is split across charges is logged in a permanent audit trail.') }}</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="text-green-600">✓</span>
                                <span>{{ __('Every action - registrations, payments, discounts - is recorded in the system Activity Log.') }}</span>
                            </li>
                        </ul>
                        <div class="mt-4 text-right">
                            <x-secondary-button x-on:click="$dispatch('close-modal', 'payment-security-modal')">{{ __('Close') }}</x-secondary-button>
                        </div>
                    </div>
                </x-modal>
            @endif

            @if ($serviceProcessing->isNotEmpty())
                @php
                    $serviceProcessingNames = $serviceProcessing->pluck('service.name')->unique()->values();

                    $pendingPaymentServices = $serviceProcessing->filter(fn (\App\Models\StudentService $studentService) => $studentService->balance() > 0)->values();
                    $overdueServices = $serviceProcessing->filter(fn (\App\Models\StudentService $studentService) => $studentService->isOverdueProcessing())->values();
                    // Not yet overdue, but due within the next 3 days - a
                    // heads-up before a service tips over into Overdue.
                    $needsAttentionServices = $serviceProcessing->filter(function (\App\Models\StudentService $studentService) {
                        $expectedReadyAt = $studentService->expectedReadyAt();

                        return $expectedReadyAt !== null && ! $studentService->isOverdueProcessing() && now()->diffInDays($expectedReadyAt, false) <= 3;
                    })->values();

                    $pendingPaymentCount = $pendingPaymentServices->count();
                    $overdueCount = $overdueServices->count();
                    $needsAttentionCount = $needsAttentionServices->count();

                    $serviceStatCards = [
                        ['key' => 'total-services', 'label' => 'Total Services', 'value' => $serviceProcessing->count(), 'description' => 'All services in progress', 'color' => 'amber', 'icon' => 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5'],
                        ['key' => 'in-progress', 'label' => 'In Progress', 'value' => $serviceProcessing->count(), 'description' => 'Currently being processed', 'color' => 'green', 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                        ['key' => 'pending-payment', 'label' => 'Pending Payment', 'value' => $pendingPaymentCount, 'description' => 'Awaiting payments', 'color' => 'indigo', 'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z'],
                        ['key' => 'overdue', 'label' => 'Overdue', 'value' => $overdueCount, 'description' => 'Overdue services', 'color' => 'orange', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                        ['key' => 'needs-attention', 'label' => 'Needs Attention', 'value' => $needsAttentionCount, 'description' => 'Due within 3 days', 'color' => 'red', 'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'],
                    ];
                    $serviceModalGroups = [
                        'total-services' => ['title' => 'Total Services', 'items' => $serviceProcessing],
                        'in-progress' => ['title' => 'In Progress', 'items' => $serviceProcessing],
                        'pending-payment' => ['title' => 'Pending Payment', 'items' => $pendingPaymentServices],
                        'overdue' => ['title' => 'Overdue Services', 'items' => $overdueServices],
                        'needs-attention' => ['title' => 'Needs Attention', 'items' => $needsAttentionServices],
                    ];
                @endphp

                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-6">
                    <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5" /></svg>
                        </span>
                        <div>
                            <h3 class="text-2xl font-bold text-navy-900">{{ __('Service Processing') }}</h3>
                            <p class="text-sm font-medium text-gray-500">{{ __('Track and manage all ongoing services') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mt-6">
                        @foreach ($serviceStatCards as $card)
                            @php $accent = $tileColor($card['color']); @endphp
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('open-modal', '{{ $card['key'] }}-modal')"
                                class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md"
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                                    </span>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($card['label']) }}</p>
                                </div>

                                <p class="text-2xl font-bold mt-3 whitespace-nowrap {{ $accent['text'] }}">{{ $card['value'] }}</p>

                                <p class="mt-1 text-xs font-medium text-gray-500">{{ __($card['description']) }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach ($serviceModalGroups as $modalKey => $group)
                    <x-modal name="{{ $modalKey }}-modal">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __($group['title']) }}</h3>
                            @if ($group['items']->isEmpty())
                                <p class="text-sm text-gray-500">{{ __('No services in this group right now.') }}</p>
                            @else
                                <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                    @foreach ($group['items'] as $studentService)
                                        <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                            <div class="min-w-0">
                                                <a href="{{ route('students.show', $studentService->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $studentService->student->name }}</a>
                                                <span class="text-gray-500"> — {{ $studentService->service->name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 whitespace-nowrap">
                                                @if ($studentService->balance() > 0 && auth()->user()->isDirector())
                                                    <span class="text-xs font-semibold text-gray-700">₦{{ number_format($studentService->balance(), 2) }}</span>
                                                @endif
                                                @if ($studentService->isOverdueProcessing())
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 text-red-700 px-2.5 py-1 text-xs font-semibold">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                        {{ __('Overdue') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-4 text-right">
                                <x-secondary-button x-on:click="$dispatch('close-modal', '{{ $modalKey }}-modal')">{{ __('Close') }}</x-secondary-button>
                            </div>
                        </div>
                    </x-modal>
                @endforeach

                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-8 mt-6" x-data="{ activeFilter: 'all', overdueOnly: false }">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gold-50 text-gold-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 8.25h16.5M5.25 19.5h13.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H5.25A1.5 1.5 0 0 0 3.75 6v12a1.5 1.5 0 0 0 1.5 1.5Z" /></svg>
                        </span>
                        <h4 class="text-lg font-bold text-gray-900">{{ __('Service List') }}</h4>
                        <span class="text-sm text-gray-500">{{ trans_choice('{1} :count service in progress|[2,*] :count services in progress', $serviceProcessing->count(), ['count' => $serviceProcessing->count()]) }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 mb-5">
                        <button
                            type="button"
                            @click="activeFilter = 'all'"
                            :class="activeFilter === 'all' ? 'bg-gold-100 text-gold-800 ring-gold-300' : 'bg-gray-50 text-gray-600 ring-gray-200 hover:bg-gray-100'"
                            class="inline-flex items-center gap-2 rounded-full ring-1 px-4 py-2 text-sm font-semibold transition"
                        >
                            {{ __('All Services') }}
                            <span class="inline-flex items-center justify-center h-5 min-w-[1.25rem] px-1 rounded-full bg-navy text-gold-400 text-xs">{{ $serviceProcessing->count() }}</span>
                        </button>
                        @foreach ($serviceProcessingNames as $serviceName)
                            <button
                                type="button"
                                @click="activeFilter = @js($serviceName)"
                                :class="activeFilter === @js($serviceName) ? 'bg-gold-100 text-gold-800 ring-gold-300' : 'bg-gray-50 text-gray-600 ring-gray-200 hover:bg-gray-100'"
                                class="inline-flex items-center gap-2 rounded-full ring-1 px-4 py-2 text-sm font-semibold transition"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0" /></svg>
                                {{ $serviceName }}
                            </button>
                        @endforeach
                        <button
                            type="button"
                            @click="overdueOnly = !overdueOnly"
                            :class="overdueOnly ? 'bg-gold-100 text-gold-800 ring-gold-300' : 'bg-gray-50 text-gray-600 ring-gray-200 hover:bg-gray-100'"
                            class="inline-flex items-center gap-2 rounded-full ring-1 px-4 py-2 text-sm font-semibold transition"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                            {{ __('Overdue Only') }}
                        </button>
                    </div>

                    <div class="space-y-3">
                        @foreach ($serviceProcessing as $studentService)
                            @php
                                $percent = $studentService->processingProgressPercent() ?? 0;
                                $overdue = $studentService->isOverdueProcessing();
                                $edge = $overdue ? 'border-red-500' : 'border-gold-400';
                                $bar = $overdue ? 'from-red-500 to-red-600' : 'from-gold-400 to-gold-500';
                                $cardBg = $overdue ? 'bg-red-50' : 'bg-gold-50/60';
                                $cardRing = $overdue ? 'ring-red-100' : 'ring-gold-200';
                                $initials = collect(explode(' ', $studentService->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                            @endphp
                            <a
                                href="{{ route('students.show', $studentService->student_id) }}"
                                x-show="(activeFilter === 'all' || activeFilter === @js($studentService->service->name)) && (!overdueOnly || {{ $overdue ? 'true' : 'false' }})"
                                class="group flex flex-wrap items-center gap-4 rounded-xl {{ $cardBg }} ring-1 {{ $cardRing }} border-l-4 {{ $edge }} p-4 transition hover:shadow-md"
                            >
                                <div class="flex items-center gap-3 min-w-[14rem] flex-1">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gold-100 text-sm font-bold text-gold-800">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="truncate font-bold text-gray-900 group-hover:text-gold-600">{{ $studentService->student->name }}</p>
                                            @if ($overdue)
                                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                                    <svg class="h-2.5 w-2.5 fill-current" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4" /></svg>
                                                    {{ __('Overdue') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-500 truncate">{{ $studentService->service->name }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-1.5 text-xs">
                                    <svg class="h-4 w-4 text-gray-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    <div>
                                        <p class="text-gray-400">{{ __('Started') }}</p>
                                        <p class="font-semibold text-gray-700">{{ $studentService->processing_started_at?->format('l, M j, Y') ?? '—' }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-1.5 text-xs">
                                    <svg class="h-4 w-4 text-gray-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    <div>
                                        <p class="text-gray-400">{{ __('Expected Ready') }}</p>
                                        <p class="font-semibold text-gray-700">{{ $studentService->expectedReadyAt()?->format('l, M j, Y') ?? '—' }}</p>
                                    </div>
                                </div>

                                <div class="w-full sm:w-40 shrink-0">
                                    <div class="flex items-baseline justify-between">
                                        <span class="text-xs font-medium text-gray-500">{{ __('Progress') }}</span>
                                        <span class="text-sm font-bold text-gray-800">{{ $percent }}%</span>
                                    </div>
                                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-full rounded-full bg-gradient-to-r {{ $bar }} transition-all" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>

                                <span class="hidden sm:flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-400 group-hover:bg-gold-100 group-hover:text-gold-600 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @php
                $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
                $vehicleIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12';
                $certificateIconPath = 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5';
            @endphp

            <div id="learners-permit-requests"></div>
            @if ($learnersPermitRequests->isNotEmpty())
                @include('dashboard.partials.service-requests', [
                    'title' => "Learner's Permit Requests",
                    'subtitle' => "Track and manage learner's permit applications",
                    'requests' => $learnersPermitRequests,
                    'stats' => $learnersPermitStats,
                    'completedLabel' => 'Permit Obtained',
                    'actionLabel' => 'Mark Obtained',
                    'actionStatus' => 'completed',
                    'pageName' => 'permit_page',
                    'iconPaths' => [$idCardIconPath, $vehicleIconPath],
                ])
            @endif

            @if ($onlineCertificateRequests->isNotEmpty())
                @include('dashboard.partials.service-requests', [
                    'title' => 'Online Certificate Requests',
                    'subtitle' => 'Track and manage online certificate requests',
                    'requests' => $onlineCertificateRequests,
                    'stats' => $onlineCertificateStats,
                    'completedLabel' => 'Certificate Obtained',
                    'actionLabel' => 'Mark Obtained',
                    'actionStatus' => 'completed',
                    'pageName' => 'certificate_page',
                    'iconPaths' => [$certificateIconPath],
                ])
            @endif

            <div id="drivers-license-requests"></div>
            @if ($driversLicenseRequests->isNotEmpty())
                @include('dashboard.partials.service-requests', [
                    'title' => "Driver's License Requests",
                    'subtitle' => "Track and manage driver's license applications",
                    'requests' => $driversLicenseRequests,
                    'stats' => $driversLicenseStats,
                    'completedLabel' => 'Licenses Obtained',
                    'actionLabel' => 'Start Processing',
                    'actionStatus' => 'processing',
                    'pageName' => 'license_page',
                    'iconPaths' => [$idCardIconPath],
                ])
            @endif

            @if ($trainingProgress->isNotEmpty())
                @php
                    $trainingStatusCards = [
                        ['key' => 'total-students', 'value' => $trainingProgressStats['total_students'], 'label' => 'Total Students', 'description' => 'All enrolled students', 'color' => 'rose', 'icon' => ['M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z']],
                        ['key' => 'in-progress', 'value' => $trainingProgressStats['in_progress'], 'label' => 'In Progress', 'description' => 'Currently training', 'color' => 'blue', 'icon' => ['M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z']],
                        ['key' => 'completed', 'value' => $trainingProgressStats['completed'], 'label' => 'Completed', 'description' => 'Training completed', 'color' => 'green', 'icon' => ['M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z']],
                        ['key' => 'not-started', 'value' => $trainingProgressStats['not_started'], 'label' => 'Not Started', 'description' => 'Yet to begin training', 'color' => 'purple', 'icon' => ['M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'M9.75 9v6M14.25 9v6']],
                        ['key' => 'expired', 'value' => $trainingProgressStats['expired'], 'label' => 'Expired', 'description' => 'Enrollment locked or expired', 'color' => 'red', 'icon' => ['M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z']],
                    ];
                    $trainingMixCards = [
                        ['key' => 'non-experience', 'value' => $trainingProgressStats['non_experience'], 'label' => 'Non-Experience', 'description' => '(Auto & Manual)', 'color' => 'teal', 'icon' => ['M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0']],
                        ['key' => 'auto-programs', 'value' => $trainingProgressStats['auto_programs'], 'label' => 'Auto Programs', 'description' => 'Students in Auto', 'color' => 'orange', 'icon' => [$vehicleIconPath]],
                        ['key' => 'manual-programs', 'value' => $trainingProgressStats['manual_programs'], 'label' => 'Manual Programs', 'description' => 'Students in Manual', 'color' => 'pink', 'icon' => ['M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.43.991a6.932 6.932 0 0 1 0 .255c-.008.38.137.751.43.992l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.213-1.28Z', 'M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z']],
                        ['key' => 'both-programs', 'value' => $trainingProgressStats['both_programs'], 'label' => 'Both Programs', 'description' => 'Students in Auto & Manual', 'color' => 'indigo', 'icon' => ['M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z']],
                    ];
                    $statusAccents = [
                        'Active' => ['bar' => 'bg-gold-500', 'chip' => 'bg-green-50 text-green-700', 'dot' => 'bg-green-500'],
                        'Completed' => ['bar' => 'bg-green-500', 'chip' => 'bg-green-50 text-green-700', 'dot' => 'bg-green-500'],
                        'Expired' => ['bar' => 'bg-red-500', 'chip' => 'bg-red-50 text-red-700', 'dot' => 'bg-red-500'],
                    ];

                    // Every tile above dispatches an open-modal event named
                    // after its key; this map supplies each modal's title and
                    // the exact records the tile's count was computed from -
                    // never a re-filtered approximation of a different list.
                    $trainingModalGroups = [
                        'total-students' => ['title' => 'All Enrolled Students', 'items' => $trainingProgressGroups['total_students']],
                        'in-progress' => ['title' => 'Students In Progress', 'items' => $trainingProgressGroups['in_progress']],
                        'completed' => ['title' => 'Completed Training', 'items' => $trainingProgressGroups['completed']],
                        'not-started' => ['title' => 'Not Started Training', 'items' => $trainingProgressGroups['not_started']],
                        'expired' => ['title' => 'Expired / Locked Enrollments', 'items' => $trainingProgressGroups['expired']],
                        'overall-progress' => ['title' => 'Overall Progress Breakdown', 'items' => $trainingProgressGroups['overall_progress']],
                        'non-experience' => ['title' => 'Non-Experience Students', 'items' => $trainingProgressGroups['non_experience']],
                        'auto-programs' => ['title' => 'Auto Program Students', 'items' => $trainingProgressGroups['auto_programs']],
                        'manual-programs' => ['title' => 'Manual Program Students', 'items' => $trainingProgressGroups['manual_programs']],
                        'both-programs' => ['title' => 'Auto & Manual Program Students', 'items' => $trainingProgressGroups['both_programs']],
                        'highest-progress' => ['title' => 'Highest Progress', 'items' => $trainingProgressGroups['highest_progress']],
                        'average-progress' => ['title' => 'Average Progress Breakdown', 'items' => $trainingProgressGroups['average_progress']],
                        'lowest-progress' => ['title' => 'Lowest Progress', 'items' => $trainingProgressGroups['lowest_progress']],
                    ];

                    // Overall Progress is a ratio against a limit (0-100%), so it
                    // renders as a radial meter rather than a flat stat tile.
                    $meterRadius = 23;
                    $meterCircumference = 2 * M_PI * $meterRadius;
                    $overallProgressPercent = max(0, min(100, (float) $trainingProgressStats['overall_progress']));
                    $meterOffset = $meterCircumference * (1 - $overallProgressPercent / 100);
                @endphp
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                        <div class="flex items-center gap-3 border-l-2 border-gold-500 pl-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-black">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapPath }}" /></svg>
                            </span>
                            <div>
                                <h3 class="text-2xl font-bold text-navy-900">{{ __('Student Training Progress') }}</h3>
                                <p class="text-sm font-medium text-gray-500">{{ __('Monitor and track student training in real-time') }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-gold-50 ring-1 ring-gold-200 px-4 py-2 text-sm font-semibold text-navy-900">
                            <svg class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            {{ __('This Month') }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </span>
                    </div>

                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">{{ __('Training Status') }}</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-5">
                        @foreach ($trainingStatusCards as $card)
                            @php $accent = $tileColor($card['color']); @endphp
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('open-modal', '{{ $card['key'] }}-modal')"
                                class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md"
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            @foreach ($card['icon'] as $d)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}" />
                                            @endforeach
                                        </svg>
                                    </span>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($card['label']) }}</p>
                                </div>

                                <p class="text-2xl font-bold mt-3 {{ $accent['text'] }}">{{ $card['value'] }}</p>

                                <p class="mt-1 text-xs font-medium text-gray-500">{{ __($card['description']) }}</p>
                            </button>
                        @endforeach
                    </div>

                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">{{ __('Program Mix') }}</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                        @php $progressAccent = $tileColor('amber'); @endphp
                        <button
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-modal', 'overall-progress-modal')"
                            class="flex items-center gap-3 text-left {{ $progressAccent['bg'] }} border-l-4 {{ $progressAccent['edge'] }} rounded-lg p-4 ring-1 {{ $progressAccent['ring'] }} transition hover:shadow-md"
                        >
                            <svg class="h-14 w-14 shrink-0" viewBox="0 0 56 56">
                                <circle cx="28" cy="28" r="{{ $meterRadius }}" fill="none" stroke="#F5E9CF" stroke-width="6" />
                                <circle cx="28" cy="28" r="{{ $meterRadius }}" fill="none" stroke="#A8762F" stroke-width="6" stroke-linecap="round" stroke-dasharray="{{ round($meterCircumference, 2) }}" stroke-dashoffset="{{ round($meterOffset, 2) }}" transform="rotate(-90 28 28)" />
                                <text x="28" y="32" text-anchor="middle" font-size="13" font-weight="800" fill="#0B1E3D">{{ $trainingProgressStats['overall_progress'] }}%</text>
                            </svg>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __('Overall Progress') }}</p>
                                <p class="mt-1 text-xs font-medium text-gray-500">{{ __('Avg. active progress') }}</p>
                            </div>
                        </button>
                        @foreach ($trainingMixCards as $card)
                            @php $accent = $tileColor($card['color']); @endphp
                            <button
                                type="button"
                                x-data
                                x-on:click="$dispatch('open-modal', '{{ $card['key'] }}-modal')"
                                class="flex flex-col text-left {{ $accent['bg'] }} border-l-4 {{ $accent['edge'] }} rounded-lg p-4 ring-1 {{ $accent['ring'] }} transition hover:shadow-md"
                            >
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $accent['chip'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            @foreach ($card['icon'] as $d)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}" />
                                            @endforeach
                                        </svg>
                                    </span>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __($card['label']) }}</p>
                                </div>

                                <p class="text-2xl font-bold mt-3 {{ $accent['text'] }}">{{ $card['value'] }}</p>

                                <p class="mt-1 text-xs font-medium text-gray-500">{{ __($card['description']) }}</p>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-6 rounded-xl bg-gray-50 ring-1 ring-gray-200 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gold-100 text-gold-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                            </span>
                            <div>
                                <h4 class="text-base font-bold text-navy-900">{{ __('Progress Summary') }}</h4>
                                <p class="text-xs font-medium text-gray-500">{{ __('Real-time overview of student training') }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-8">
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'highest-progress-modal')" class="flex items-center gap-2 text-left transition hover:opacity-80">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                                </span>
                                <div>
                                    <p class="text-lg font-extrabold text-green-700 leading-none">{{ $trainingProgressStats['highest_progress'] }}%</p>
                                    <p class="text-xs font-medium text-gray-500 whitespace-nowrap">{{ __('Highest Progress') }}</p>
                                </div>
                            </button>
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'average-progress-modal')" class="flex items-center gap-2 text-left transition hover:opacity-80">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gold-100 text-gold-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                                </span>
                                <div>
                                    <p class="text-lg font-extrabold text-gold-700 leading-none">{{ $trainingProgressStats['average_progress'] }}%</p>
                                    <p class="text-xs font-medium text-gray-500 whitespace-nowrap">{{ __('Average Progress') }}</p>
                                </div>
                            </button>
                            <button type="button" x-data x-on:click="$dispatch('open-modal', 'lowest-progress-modal')" class="flex items-center gap-2 text-left transition hover:opacity-80">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.306-4.306a11.95 11.95 0 0 1 5.814 5.518l2.74 1.22m0 0v-5.94m0 5.94h-5.94" /></svg>
                                </span>
                                <div>
                                    <p class="text-lg font-extrabold text-rose-700 leading-none">{{ $trainingProgressStats['lowest_progress'] }}%</p>
                                    <p class="text-xs font-medium text-gray-500 whitespace-nowrap">{{ __('Lowest Progress') }}</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                @foreach ($trainingModalGroups as $modalKey => $group)
                    <x-modal name="{{ $modalKey }}-modal">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __($group['title']) }}</h3>
                            @if ($group['items']->isEmpty())
                                <p class="text-sm text-gray-500">{{ __('No students in this group right now.') }}</p>
                            @else
                                <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
                                    @foreach ($group['items'] as $enrollment)
                                        @php
                                            $modalRowLabel = $enrollment->trainingStatusLabel();
                                            $modalRowPercent = $enrollment->trainingCompletionPercentage();
                                            $modalRowAccent = $statusAccents[$modalRowLabel] ?? $statusAccents['Active'];
                                        @endphp
                                        <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                            <div class="min-w-0">
                                                <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-gold-600 hover:underline font-medium">{{ $enrollment->student->name }}</a>
                                                <span class="text-gray-500"> — {{ $enrollment->course->name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 whitespace-nowrap">
                                                <span class="text-xs font-semibold text-gray-700">{{ $modalRowPercent }}%</span>
                                                <span class="inline-flex items-center gap-1.5 rounded-full {{ $modalRowAccent['chip'] }} px-2.5 py-1 text-xs font-semibold">
                                                    <span class="h-1.5 w-1.5 rounded-full {{ $modalRowAccent['dot'] }}"></span>
                                                    {{ __($modalRowLabel) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-4 text-right">
                                <x-secondary-button x-on:click="$dispatch('close-modal', '{{ $modalKey }}-modal')">{{ __('Close') }}</x-secondary-button>
                            </div>
                        </div>
                    </x-modal>
                @endforeach

                @php
                    $rowPalette = [
                        ['border' => 'border-gold-400', 'bg' => 'bg-gold-50/70', 'avatar' => 'bg-gold-400'],
                        ['border' => 'border-blue-400', 'bg' => 'bg-blue-50/70', 'avatar' => 'bg-blue-400'],
                        ['border' => 'border-purple-400', 'bg' => 'bg-purple-50/70', 'avatar' => 'bg-purple-400'],
                        ['border' => 'border-green-400', 'bg' => 'bg-green-50/70', 'avatar' => 'bg-green-400'],
                        ['border' => 'border-rose-400', 'bg' => 'bg-rose-50/70', 'avatar' => 'bg-rose-400'],
                    ];
                    $trainingProgressReportPages = (int) ceil(max($trainingProgressTotalEnrollments, 1) / 20);
                @endphp
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 sm:p-8 mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-navy text-gold-400">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 8.25h16.5M5.25 19.5h13.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H5.25A1.5 1.5 0 0 0 3.75 6v12a1.5 1.5 0 0 0 1.5 1.5Z" /></svg>
                            </span>
                            <div>
                                <h4 class="text-xl font-bold text-navy-900">{{ __('Training Overview') }}</h4>
                                <p class="text-sm text-gray-500">{{ __('Detailed progress of all students') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('training-progress.index') }}" class="inline-flex items-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-bold text-gold-400 hover:bg-navy-700 transition">
                            {{ __('View All Students') }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" /></svg>
                        </a>
                    </div>

                    <div>
                    <div class="overflow-x-auto">
                        <div class="w-full min-w-[920px]">
                            <div class="grid grid-cols-[40px_2.4fr_1.5fr_110px_1.5fr_130px_40px] gap-4 rounded-t-lg bg-navy px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-gold-400" role="row">
                                <span class="[grid-area:1/1]">#</span>
                                <span class="[grid-area:1/2]">{{ __('Student') }}</span>
                                <span class="[grid-area:1/3]">{{ __('Program') }}</span>
                                <span class="[grid-area:1/4]">{{ __('Duration') }}</span>
                                <span class="[grid-area:1/5]">{{ __('Overall Progress') }}</span>
                                <span class="[grid-area:1/6]">{{ __('Status') }}</span>
                                <span class="[grid-area:1/7]"></span>
                            </div>
                            <div class="space-y-2 pt-2">
                                @foreach ($trainingProgress as $enrollment)
                                    @php
                                        $label = $enrollment->trainingStatusLabel();
                                        $percent = $enrollment->trainingCompletionPercentage();
                                        $accent = $statusAccents[$label] ?? $statusAccents['Active'];
                                        $initials = collect(explode(' ', $enrollment->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                        $experienceLabel = is_null($enrollment->student->has_driving_experience) ? null : ($enrollment->student->has_driving_experience ? __('Partial Experience') : __('Non-Experience'));
                                        $transmissionLabels = ['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Auto & Manual'];
                                        $transmissionLabel = $transmissionLabels[$enrollment->course->course_type] ?? null;
                                        $rowAccent = $rowPalette[$loop->index % count($rowPalette)];
                                    @endphp
                                    <a
                                        href="{{ route('students.show', $enrollment->student_id) }}"
                                        class="group grid grid-cols-[40px_2.4fr_1.5fr_110px_1.5fr_130px_40px] gap-4 items-center rounded-lg border-l-4 {{ $rowAccent['border'] }} {{ $rowAccent['bg'] }} px-4 py-4 transition hover:brightness-95"
                                        role="row"
                                    >
                                        <div class="[grid-area:1/1] text-sm font-semibold text-gray-400">{{ $loop->iteration }}</div>
                                        <div class="[grid-area:1/2] flex items-center gap-3 min-w-0">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white {{ $rowAccent['avatar'] }}">{{ $initials }}</span>
                                            <span class="truncate font-semibold text-gray-900 group-hover:text-gold-600">{{ $enrollment->student->name }}</span>
                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/70 text-gray-400">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                            </span>
                                        </div>
                                        <div class="[grid-area:1/3] min-w-0 text-sm">
                                            <p class="font-semibold text-gray-900">{{ $experienceLabel ?? $enrollment->course->name }}</p>
                                            @if ($transmissionLabel)
                                                <p class="text-gray-500">{{ $transmissionLabel }}</p>
                                            @endif
                                        </div>
                                        <div class="[grid-area:1/4] flex items-center gap-1.5 text-sm text-gray-600">
                                            <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                            {{ $enrollment->course->duration_weeks }} {{ __('Weeks') }}
                                        </div>
                                        <div class="[grid-area:1/5]">
                                            <p class="text-sm font-bold text-gray-900">{{ $percent }}%</p>
                                            <div class="mt-1 h-1.5 w-full max-w-[8rem] overflow-hidden rounded-full bg-gray-200">
                                                <div class="h-full rounded-full {{ $accent['bar'] }}" style="width: {{ $percent }}%"></div>
                                            </div>
                                        </div>
                                        <div class="[grid-area:1/6]">
                                            <span class="inline-flex items-center gap-1.5 rounded-full {{ $accent['chip'] }} px-3 py-1 text-xs font-semibold">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}"></span>
                                                {{ __($label) }}
                                            </span>
                                        </div>
                                        <div class="[grid-area:1/7] flex justify-end">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white/70 text-gray-400 group-hover:bg-gold-100 group-hover:text-gold-600 transition">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-500">
                            {{ __('Showing 1 - :count of :total students', ['count' => $trainingProgress->count(), 'total' => number_format($trainingProgressTotalEnrollments)]) }}
                        </p>
                        @if ($trainingProgressReportPages > 1)
                            <nav class="flex items-center gap-1.5">
                                <a href="{{ route('training-progress.index') }}" class="flex h-8 w-8 items-center justify-center rounded-full ring-1 ring-gray-300 text-gray-400 hover:bg-gray-50 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                                </a>
                                @for ($page = 1; $page <= min($trainingProgressReportPages, 5); $page++)
                                    @if ($page === 1)
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">1</span>
                                    @else
                                        <a href="{{ route('training-progress.index', ['page' => $page]) }}" class="flex h-8 w-8 items-center justify-center rounded-full ring-1 ring-gray-300 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">{{ $page }}</a>
                                    @endif
                                @endfor
                                <a href="{{ route('training-progress.index', ['page' => 2]) }}" class="flex h-8 w-8 items-center justify-center rounded-full ring-1 ring-gray-300 text-gray-400 hover:bg-gray-50 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                </a>
                            </nav>
                        @endif
                    </div>
                    </div>
                </div>
            @endif

            <div class="mt-10 sm:-mx-6 lg:-mx-8 print:hidden" aria-hidden="true">
                <svg viewBox="0 0 1440 90" preserveAspectRatio="none" class="block w-full h-14 sm:h-16">
                    <path fill="#C9A66B" d="M0,30 C240,70 480,5 720,35 C960,65 1200,10 1440,40 L1440,90 L0,90 Z" />
                    <path fill="#0B1E3D" d="M0,40 C240,80 480,15 720,45 C960,75 1200,20 1440,50 L1440,90 L0,90 Z" />
                </svg>
                <div class="bg-navy py-4 text-center">
                    <p class="text-sm italic text-gold-200">{{ __('Driving Excellence. Managing Progress.') }}</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>