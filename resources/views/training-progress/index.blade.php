<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
            </span>
            <div class="min-w-0">
                <h2 class="font-extrabold text-xl text-white leading-tight truncate">{{ __('Training Overview') }}</h2>
                <p class="text-sm text-gray-400 truncate">{{ __('Detailed progress of all students in training programs') }}</p>
            </div>
        </div>
    </x-slot>

    @php
        $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $peopleIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $clockIconPath = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $flagIconPath = 'M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $vehicleIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12';
        $eyeIconPaths = ['M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.573-3.007-9.963-7.178Z', 'M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'];
        $dotsIconPath = 'M12 6.75h.007v.007H12V6.75Zm0 5.25h.007v.007H12V12Zm0 5.25h.007v.007H12v-.007Z';
        $noSymbolIconPath = 'M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';

        $programBadgeColors = [
            'bg-blue-50 text-blue-700', 'bg-purple-50 text-purple-700', 'bg-gold-50 text-gold-700', 'bg-green-50 text-green-700', 'bg-rose-50 text-rose-700',
        ];

        $statusAccents = [
            'Active' => ['bar' => 'bg-gold-500', 'badge' => 'amber', 'border' => 'border-gold-400'],
            'Completed' => ['bar' => 'bg-blue-500', 'badge' => 'blue', 'border' => 'border-blue-400'],
            'Expired' => ['bar' => 'bg-red-500', 'badge' => 'red', 'border' => 'border-red-400'],
        ];

        $rowPalette = [
            'bg-gold-400', 'bg-blue-400', 'bg-purple-400', 'bg-green-400', 'bg-rose-400',
        ];

        $heroCards = [
            ['title' => 'Total Students', 'value' => $totalStudents ?? 0, 'bg' => 'bg-navy', 'text' => 'text-white', 'sub' => 'text-navy-300', 'chip' => 'bg-gold-500/20 text-gold-400', 'icon' => $peopleIconPath],
            ['title' => 'Active in Training', 'value' => $statusCounts['active'] ?? 0, 'bg' => 'bg-green-700', 'text' => 'text-white', 'sub' => 'text-green-100', 'chip' => 'bg-white/15 text-white', 'icon' => $academicCapIconPath],
            ['title' => 'Training Today', 'value' => $trainingToday ?? 0, 'bg' => 'bg-gold-500', 'text' => 'text-navy', 'sub' => 'text-navy/70', 'chip' => 'bg-navy/10 text-navy', 'icon' => $clockIconPath],
            ['title' => 'Training Expired', 'value' => $statusCounts['locked'] ?? 0, 'bg' => 'bg-red-700', 'text' => 'text-white', 'sub' => 'text-red-100', 'chip' => 'bg-white/15 text-white', 'icon' => $flagIconPath],
        ];

        $statusTabs = [
            ['value' => null, 'label' => 'All Students', 'count' => $totalStudents ?? 0],
            ['value' => 'active', 'label' => 'Active', 'count' => $statusCounts['active'] ?? 0],
            ['value' => 'locked', 'label' => 'Expired', 'count' => $statusCounts['locked'] ?? 0],
            ['value' => 'completed', 'label' => 'Completed', 'count' => $statusCounts['completed'] ?? 0],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (($statusFilter ?? null) === 'approaching_completion')
                @php
                    $gridCols = 'grid-cols-[40px_1.8fr_1.4fr_140px_90px_90px_120px_140px_110px_110px]';
                    $approachingHeroCards = [
                        ['title' => 'Total Enrolments', 'value' => $totalStudents ?? 0, 'bg' => 'bg-navy', 'text' => 'text-white', 'chip' => 'bg-gold-500/20 text-gold-400', 'icon' => $peopleIconPath],
                        ['title' => 'Active Training', 'value' => $statusCounts['active'] ?? 0, 'bg' => 'bg-green-700', 'text' => 'text-white', 'chip' => 'bg-white/15 text-white', 'icon' => $academicCapIconPath],
                        ['title' => 'Completed', 'value' => $statusCounts['completed'] ?? 0, 'bg' => 'bg-gold-500', 'text' => 'text-navy', 'chip' => 'bg-navy/10 text-navy', 'icon' => $checkCircleIconPath],
                        ['title' => 'Near Completion', 'value' => $enrollments->total(), 'bg' => 'bg-red-700', 'text' => 'text-white', 'chip' => 'bg-white/15 text-white', 'icon' => $clockIconPath],
                    ];
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    @foreach ($approachingHeroCards as $card)
                        <div class="relative overflow-hidden rounded-xl {{ $card['bg'] }} p-5 shadow-sm">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $card['chip'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                            </span>
                            <p class="mt-4 text-sm font-medium {{ $card['text'] }}">{{ __($card['title']) }}</p>
                            <p class="text-2xl font-extrabold tabular-nums {{ $card['text'] }}">{{ number_format($card['value']) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 bg-gold-50 px-6 sm:px-8 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gold-500/15 text-gold-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                            </span>
                            <div>
                                <h3 class="text-base font-bold text-gray-900">{{ __('Student Training Progress') }}</h3>
                                <p class="text-sm text-gray-600">{{ __('Showing only students nearing their training-day limit (:days day(s) or fewer remaining).', ['days' => \App\Models\Enrollment::TRAINING_DAYS_REMAINING_THRESHOLD]) }}</p>
                            </div>
                        </div>
                        <a href="{{ route('training-progress.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $peopleIconPath }}" /></svg>
                            {{ __('View All Enrollments') }}
                        </a>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="overflow-x-auto">
                            <div class="w-full min-w-[1300px]">
                                <div class="grid {{ $gridCols }} gap-4 rounded-t-lg bg-navy px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-gold-400">
                                    <span>#</span>
                                    <span class="sticky left-0 z-10 bg-navy">{{ __('Student') }}</span>
                                    <span>{{ __('Programme') }}</span>
                                    <span>{{ __('Start Date') }}</span>
                                    <span>{{ __('Total Days') }}</span>
                                    <span>{{ __('Days Used') }}</span>
                                    <span>{{ __('Days Remaining') }}</span>
                                    <span>{{ __('Expected Completion') }}</span>
                                    <span>{{ __('Completion') }}</span>
                                    <span>{{ __('Status') }}</span>
                                </div>

                                <div class="space-y-2 pt-2">
                                    @forelse ($enrollments as $enrollment)
                                        @php
                                            $trainingProgressInitials = collect(explode(' ', $enrollment->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                            $rowAccentBorder = $statusAccents[$enrollment->trainingStatusLabel()]['border'] ?? 'border-gold-400';
                                            $avatarColor = $rowPalette[$loop->index % count($rowPalette)];
                                            $programBadgeColor = $programBadgeColors[$loop->index % count($programBadgeColors)];
                                            $rowNumber = $enrollments->firstItem() + $loop->index;
                                            $label = $enrollment->trainingStatusLabel();
                                            $percent = $enrollment->trainingCompletionPercentage();
                                        @endphp
                                        <div class="grid {{ $gridCols }} gap-4 items-center rounded-lg border-l-4 {{ $rowAccentBorder }} bg-gray-50/70 px-4 py-4">
                                            <div class="text-sm font-semibold text-gray-400">{{ $rowNumber }}</div>
                                            <div class="min-w-0 sticky left-0 z-10 bg-gray-50">
                                                <a href="{{ route('students.show', $enrollment->student_id) }}" class="group flex items-center gap-2.5">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $avatarColor }}">{{ $trainingProgressInitials }}</span>
                                                    <span class="min-w-0">
                                                        <span class="block truncate font-semibold text-gray-900 group-hover:text-gold-600">{{ $enrollment->student->name }}</span>
                                                        <span class="block text-xs font-mono text-gray-500">{{ $enrollment->student->student_id_number }}</span>
                                                    </span>
                                                </a>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold {{ $programBadgeColor }}">
                                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                                    {{ $enrollment->course->name }} ({{ $enrollment->course->duration_weeks }} {{ __('Weeks') }})
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-600">{{ optional($enrollment->enrolled_at)->format('l, M j, Y') ?? '—' }}</div>
                                            <div class="text-sm text-gray-600">{{ $enrollment->course->totalTrainingDays() }}</div>
                                            <div class="text-sm text-gray-600">{{ $enrollment->attendedDays() }}</div>
                                            <div>
                                                <span class="inline-flex items-center justify-center rounded-full px-2.5 py-1 text-xs font-bold {{ $enrollment->remainingDays <= 1 ? 'bg-red-100 text-red-700' : 'bg-gold-100 text-gold-700' }}">{{ $enrollment->remainingDays }}</span>
                                            </div>
                                            <div class="text-sm text-gray-600">{{ optional($enrollment->expectedCompletionDate())->format('l, M j, Y') ?? '—' }}</div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">{{ $percent }}%</p>
                                                <div class="mt-1 h-1.5 w-20 overflow-hidden rounded-full bg-gray-200">
                                                    <div class="h-full rounded-full bg-green-500" style="width: {{ $percent }}%"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ match ($label) {
                                                    'Completed' => 'bg-blue-50 text-blue-700',
                                                    'Expired' => 'bg-red-50 text-red-700',
                                                    default => 'bg-green-50 text-green-700',
                                                } }}">
                                                    <span class="h-1.5 w-1.5 rounded-full {{ match ($label) {
                                                        'Completed' => 'bg-blue-500',
                                                        'Expired' => 'bg-red-500',
                                                        default => 'bg-green-500',
                                                    } }}"></span>
                                                    {{ __($label) }}
                                                </span>
                                                @if ($enrollment->status === 'locked')
                                                    <span class="block text-xs text-gray-500 mt-0.5">{{ $enrollment->lockedReasonLabel() }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="px-4 py-10 text-center">
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-50 text-gray-300">
                                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                                                </span>
                                                <p class="text-sm text-gray-500">{{ __('No enrollments yet.') }}</p>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            {{ $enrollments->links() }}
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    @foreach ($heroCards as $card)
                        <div class="relative overflow-hidden rounded-xl {{ $card['bg'] }} p-5 shadow-sm">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $card['chip'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                            </span>
                            <p class="mt-4 text-sm font-medium {{ $card['text'] }}">{{ __($card['title']) }}</p>
                            <p class="text-2xl font-extrabold tabular-nums {{ $card['text'] }}">{{ number_format($card['value']) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white ring-1 ring-gray-200 rounded-xl p-4 mb-6 flex flex-wrap items-center gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($statusTabs as $tab)
                            <a href="{{ route('training-progress.index', array_filter(['status' => $tab['value'], 'course_id' => request('course_id')])) }}"
                               class="rounded-full px-4 py-2 text-sm font-bold transition {{ ($statusFilter ?? null) === $tab['value'] ? 'bg-navy text-gold-400' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ __($tab['label']) }} ({{ number_format($tab['count']) }})
                            </a>
                        @endforeach
                    </div>

                    <span class="flex-1"></span>

                    <form method="get" action="{{ route('training-progress.index') }}">
                        @if ($statusFilter ?? null)
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        <x-select name="course_id" onchange="this.form.submit()" class="text-sm">
                            <option value="">{{ __('All Programmes') }}</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->name }}</option>
                            @endforeach
                        </x-select>
                    </form>

                    <a href="{{ route('training-progress.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $peopleIconPath }}" /></svg>
                        {{ __('View All Students') }}
                    </a>
                </div>

                <div class="bg-white ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="p-6">
                        <div class="sm:hidden space-y-3">
                            @forelse ($enrollments as $enrollment)
                                @php
                                    $initials = collect(explode(' ', $enrollment->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                    $label = $enrollment->trainingStatusLabel();
                                    $accent = $statusAccents[$label] ?? $statusAccents['Active'];
                                    $avatarColor = $rowPalette[$loop->index % count($rowPalette)];
                                    $experienceLabel = is_null($enrollment->student->has_driving_experience) ? null : ($enrollment->student->has_driving_experience ? __('Partial Experience') : __('Non-Experience'));
                                    $transmissionLabels = ['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Auto & Manual'];
                                    $transmissionLabel = $transmissionLabels[$enrollment->course->course_type] ?? null;
                                    $percent = $enrollment->trainingCompletionPercentage();
                                @endphp
                                <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $accent['border'] }} p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="flex items-center gap-2 min-w-0">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $avatarColor }}">{{ $initials }}</span>
                                            <span class="min-w-0">
                                                <span class="block font-semibold text-gray-900 truncate">{{ $enrollment->student->name }}</span>
                                                <span class="block text-xs text-gray-500">{{ $enrollment->student->phone }}</span>
                                            </span>
                                        </a>
                                        <div class="text-right">
                                            <x-badge :color="$accent['badge']">{{ __($label) }}</x-badge>
                                            @if ($enrollment->status === 'locked')
                                                <span class="block mt-0.5 text-xs text-gray-500">{{ $enrollment->lockedReasonLabel() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="mt-2 flex items-center gap-1.5 text-sm text-gray-600">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                        {{ $experienceLabel ?? $enrollment->course->name }}{{ $transmissionLabel ? ' ('.$transmissionLabel.')' : '' }}
                                    </p>
                                    <p class="mt-1 flex items-center gap-1.5 text-sm text-gray-600">
                                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                        {{ $enrollment->course->duration_weeks }} {{ __('Weeks') }}
                                    </p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-200">
                                            <div class="h-full rounded-full {{ $accent['bar'] }}" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-gray-700">{{ $percent }}%</span>
                                    </div>
                                    <div class="mt-3 flex items-center gap-4 border-t border-gray-100 pt-3">
                                        <a href="{{ route('students.show', $enrollment->student_id) }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                        @if ($enrollment->canUpgrade() && auth()->user()->isDirector())
                                            <a href="{{ route('enrollments.upgrade.create', $enrollment->id) }}" class="text-sm font-semibold text-gray-600 hover:underline">{{ __('Upgrade') }}</a>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-sm text-gray-500">{{ __('No enrollments yet.') }}</p>
                            @endforelse
                        </div>

                        <div class="hidden sm:block overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                        <th class="px-3 py-3">#</th>
                                        <th class="px-3 py-3 sticky left-0 z-10 bg-navy">{{ __('Student') }}</th>
                                        <th class="px-3 py-3">{{ __('Program') }}</th>
                                        <th class="px-3 py-3">{{ __('Duration') }}</th>
                                        <th class="px-3 py-3">{{ __('Progress') }}</th>
                                        <th class="px-3 py-3">{{ __('Status') }}</th>
                                        <th class="px-3 py-3 text-right">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($enrollments as $enrollment)
                                        @php
                                            $initials = collect(explode(' ', $enrollment->student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                            $label = $enrollment->trainingStatusLabel();
                                            $accent = $statusAccents[$label] ?? $statusAccents['Active'];
                                            $avatarColor = $rowPalette[$loop->index % count($rowPalette)];
                                            $experienceLabel = is_null($enrollment->student->has_driving_experience) ? null : ($enrollment->student->has_driving_experience ? __('Partial Experience') : __('Non-Experience'));
                                            $transmissionLabels = ['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Auto & Manual'];
                                            $transmissionLabel = $transmissionLabels[$enrollment->course->course_type] ?? null;
                                            $percent = $enrollment->trainingCompletionPercentage();
                                        @endphp
                                        <tr class="border-l-4 {{ $accent['border'] }}">
                                            <td class="px-3 py-3 text-sm align-top text-gray-500">{{ $enrollments->firstItem() + $loop->index }}</td>
                                            <td class="px-3 py-3 text-sm align-top sticky left-0 z-10 bg-white">
                                                <a href="{{ route('students.show', $enrollment->student_id) }}" class="group flex items-center gap-2.5">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $avatarColor }}">{{ $initials }}</span>
                                                    <span class="min-w-0">
                                                        <span class="block font-semibold text-gray-900 group-hover:text-gold-600">{{ $enrollment->student->name }}</span>
                                                        <span class="block text-xs text-gray-500">{{ $enrollment->student->phone }}</span>
                                                    </span>
                                                </a>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top text-gray-600">
                                                <span class="flex items-center gap-1.5">
                                                    <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                                    {{ $experienceLabel ?? $enrollment->course->name }}{{ $transmissionLabel ? ' ('.$transmissionLabel.')' : '' }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top text-gray-600">
                                                <span class="flex items-center gap-1.5">
                                                    <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                                    {{ $enrollment->course->duration_weeks }} {{ __('Weeks') }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top">
                                                <div class="flex items-center gap-2">
                                                    <div class="h-1.5 w-24 overflow-hidden rounded-full bg-gray-200">
                                                        <div class="h-full rounded-full {{ $accent['bar'] }}" style="width: {{ $percent }}%"></div>
                                                    </div>
                                                    <span class="text-xs font-bold text-gray-700">{{ $percent }}%</span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top">
                                                <x-badge :color="$accent['badge']">{{ __($label) }}</x-badge>
                                                @if ($enrollment->status === 'locked')
                                                    <span class="block mt-0.5 text-xs text-gray-500">{{ $enrollment->lockedReasonLabel() }}</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top text-right">
                                                <div class="flex items-center justify-end gap-1" x-data="{ open: false }">
                                                    <a href="{{ route('students.show', $enrollment->student_id) }}" title="{{ __('View') }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $eyeIconPaths[0] }}" /><path stroke-linecap="round" stroke-linejoin="round" d="{{ $eyeIconPaths[1] }}" /></svg>
                                                    </a>
                                                    <div class="relative">
                                                        <button type="button" x-on:click="open = ! open" x-on:click.away="open = false" title="{{ __('More') }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $dotsIconPath }}" /></svg>
                                                        </button>
                                                        <div x-show="open" x-cloak class="absolute right-0 z-20 mt-1 w-44 rounded-lg bg-white py-1 shadow-lg ring-1 ring-gray-200">
                                                            <a href="{{ route('students.show', $enrollment->student_id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('View Profile') }}</a>
                                                            @if ($enrollment->canUpgrade() && auth()->user()->isDirector())
                                                                <a href="{{ route('enrollments.upgrade.create', $enrollment->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Upgrade Programme') }}</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                                                {{ __('No enrollments yet.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $enrollments->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
