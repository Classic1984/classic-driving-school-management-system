<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Student Management') }}
        </h2>
    </x-slot>

    @php
        $statusAccent = [
            'active' => ['color' => 'green', 'border' => 'border-green-500'],
            'completed' => ['color' => 'blue', 'border' => 'border-blue-500'],
            'withdrawn' => ['color' => 'red', 'border' => 'border-red-500'],
        ];
        $isWalkinView = request('enrollment') === 'walkin';
        $serviceStatusAccent = [
            'paid' => ['color' => 'green', 'border' => 'border-green-500'],
            'part_payment' => ['color' => 'amber', 'border' => 'border-gold-500'],
            'unpaid' => ['color' => 'red', 'border' => 'border-red-500'],
        ];
        $peopleIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
        $pauseCircleIconPath = 'M15 9.75v4.5m-6-4.5v4.5m11.25-2.25a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $academicCapIconPath = 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $funnelIconPath = 'M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z';
        $clipboardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Students') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage and track every registered student') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if (auth()->user()->isDirector())
                        <a href="{{ route('referral-source-report.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                            {{ __('View Referral Source Report') }}
                        </a>
                    @endif
                    <a href="{{ route('students.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        {{ __('Add Student') }}
                    </a>
                </div>
            </div>

            @if (session('status') === 'student-created')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Student registered successfully.') }}</p>
            @elseif (session('status') === 'student-updated')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Student updated successfully.') }}</p>
            @elseif (session('status') === 'student-deleted')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Student removed successfully.') }}</p>
            @endif

            @php
                $studentStatBaseParams = array_filter(['enrollment' => request('enrollment')]);
                $studentStatCards = [
                    ['label' => 'Total Students', 'value' => $totalStudents, 'theme' => 'dark', 'path' => $peopleIconPath, 'href' => route('students.index', $studentStatBaseParams)],
                    ['label' => 'Active', 'value' => $activeStudents, 'theme' => 'green', 'path' => $checkCircleIconPath, 'href' => route('students.index', [...$studentStatBaseParams, 'status' => 'active'])],
                    ['label' => 'Inactive', 'value' => $inactiveStudents, 'theme' => 'red', 'path' => $pauseCircleIconPath, 'href' => route('students.index', [...$studentStatBaseParams, 'status' => 'withdrawn'])],
                    ['label' => 'Completed', 'value' => $completedStudents, 'theme' => 'blue', 'path' => $academicCapIconPath, 'href' => route('students.index', [...$studentStatBaseParams, 'status' => 'completed'])],
                ];
                $studentStatThemes = [
                    'dark' => ['card' => 'bg-navy', 'icon' => 'bg-white/10 text-gold-400', 'value' => 'text-white', 'label' => 'text-gray-300'],
                    'green' => ['card' => 'bg-green-50', 'icon' => 'bg-white text-green-600', 'value' => 'text-green-700', 'label' => 'text-gray-600'],
                    'red' => ['card' => 'bg-red-50', 'icon' => 'bg-white text-red-500', 'value' => 'text-red-600', 'label' => 'text-gray-600'],
                    'blue' => ['card' => 'bg-blue-50', 'icon' => 'bg-white text-blue-600', 'value' => 'text-blue-700', 'label' => 'text-gray-600'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mb-6">
                @foreach ($studentStatCards as $card)
                    @php
                        $theme = $studentStatThemes[$card['theme']];
                    @endphp
                    <a href="{{ $card['href'] }}" class="flex items-center gap-3 sm:gap-4 rounded-2xl {{ $theme['card'] }} p-4 sm:p-5 transition hover:brightness-110">
                        <span class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl {{ $theme['icon'] }}">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['path'] }}" /></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-3xl font-extrabold {{ $theme['value'] }} leading-none">{{ $card['value'] }}</p>
                            <p class="mt-1 text-xs sm:text-sm {{ $theme['label'] }} whitespace-nowrap">{{ __($card['label']) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="bg-white ring-1 ring-gray-200 rounded-xl p-6 mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="h-5 w-5 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $funnelIconPath }}" /></svg>
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Filter Students') }}</h3>
                </div>

                <form method="get" action="{{ route('students.index') }}" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <x-input-label for="search" :value="__('Search')" />
                        <div class="relative mt-1">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <x-text-input id="search" name="search" type="text" class="block w-full pl-9" placeholder="{{ __('Name, email, or phone...') }}" :value="request('search')" />
                        </div>
                    </div>

                    <div class="w-full sm:w-auto">
                        <x-input-label for="status" :value="__('Status')" />
                        <x-select id="status" name="status" class="mt-1 block w-full sm:w-36">
                            <option value="">{{ __('All') }}</option>
                            @foreach (['active' => 'Active', 'completed' => 'Completed', 'withdrawn' => 'Withdrawn'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ __($label) }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="w-full sm:w-auto">
                        <x-input-label for="course_id" :value="__('Course')" />
                        <x-select id="course_id" name="course_id" class="mt-1 block w-full sm:w-48">
                            <option value="">{{ __('All Courses') }}</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="w-full sm:w-auto">
                        <x-input-label for="payment" :value="__('Payment')" />
                        <x-select id="payment" name="payment" class="mt-1 block w-full sm:w-36">
                            <option value="">{{ __('All') }}</option>
                            <option value="clear" @selected(request('payment') === 'clear')>{{ __('Clear') }}</option>
                            <option value="locked" @selected(request('payment') === 'locked')>{{ __('Locked') }}</option>
                        </x-select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $funnelIconPath }}" /></svg>
                            {{ __('Apply Filters') }}
                        </button>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            @if ($isWalkinView)
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                        <div class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" /></svg>
                            <div>
                                <h3 class="text-base font-bold text-navy">{{ __('Walk-in Services Only') }}</h3>
                                <p class="text-xs font-medium text-black/70">{{ __("Learner's Permit / Driver's License Processing - no course enrollment") }}</p>
                            </div>
                        </div>
                        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy px-3 py-2 text-sm font-semibold text-gold-400 hover:bg-navy-600 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                            {{ __('All Students') }}
                        </a>
                    </div>

                    <div class="p-6">
                        <div class="sm:hidden space-y-3">
                            @forelse ($students as $student)
                                @php
                                    $initials = collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                    $totalCharged = $student->studentServices->sum('price');
                                    $totalPaid = $student->studentServices->sum->amountPaid();
                                    $overallStatus = $totalCharged <= 0 ? 'unpaid' : ($totalPaid >= $totalCharged ? 'paid' : ($totalPaid > 0 ? 'part_payment' : 'unpaid'));
                                    $serviceAccent = $serviceStatusAccent[$overallStatus];
                                @endphp
                                <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $serviceAccent['border'] }} p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-800 truncate">{{ $student->name }}</p>
                                                <p class="text-xs font-mono text-gray-400">{{ $student->student_id_number }}</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('students.show', $student) }}" class="shrink-0 text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-600">{{ $student->phone }}</p>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @forelse ($student->studentServices as $studentService)
                                            <x-badge color="blue">{{ $studentService->service->name }}</x-badge>
                                        @empty
                                            <span class="text-gray-400">&mdash;</span>
                                        @endforelse
                                    </div>
                                    <div class="mt-2 flex items-center justify-between">
                                        @if (auth()->user()->isDirector())
                                            <span class="text-sm font-semibold text-gray-800">₦{{ number_format($totalCharged, 2) }}</span>
                                        @else
                                            <span></span>
                                        @endif
                                        <x-badge :color="$serviceAccent['color']">{{ __(match ($overallStatus) {
                                            'paid' => 'Paid',
                                            'part_payment' => 'Part Payment',
                                            default => 'Unpaid',
                                        }) }}</x-badge>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-sm text-gray-500">{{ __('No walk-in students yet.') }}</p>
                            @endforelse
                        </div>

                        <div class="hidden sm:block overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                        <th class="px-3 py-3">#</th>
                                        <th class="px-3 py-3 sticky left-0 z-10 bg-navy">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                                                {{ __('Student') }}
                                            </span>
                                        </th>
                                        <th class="px-3 py-3">{{ __('Phone') }}</th>
                                        <th class="px-3 py-3">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                                                {{ __('Service(s) Taken') }}
                                            </span>
                                        </th>
                                        @if (auth()->user()->isDirector())
                                            <th class="px-3 py-3">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z" /></svg>
                                                    {{ __('Amount') }}
                                                </span>
                                            </th>
                                        @endif
                                        <th class="px-3 py-3">{{ __('Payment Status') }}</th>
                                        <th class="px-3 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($students as $student)
                                        @php
                                            $initials = collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                            $totalCharged = $student->studentServices->sum('price');
                                            $totalPaid = $student->studentServices->sum->amountPaid();
                                            $overallStatus = $totalCharged <= 0 ? 'unpaid' : ($totalPaid >= $totalCharged ? 'paid' : ($totalPaid > 0 ? 'part_payment' : 'unpaid'));
                                            $serviceAccent = $serviceStatusAccent[$overallStatus];
                                        @endphp
                                        <tr class="border-l-4 {{ $serviceAccent['border'] }}">
                                            <td class="px-3 py-3 text-sm align-top text-gray-500">{{ $students->firstItem() + $loop->index }}</td>
                                            <td class="px-3 py-3 text-sm align-top sticky left-0 z-10 bg-white">
                                                <div class="flex items-center gap-2">
                                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                                    <div>
                                                        <p class="font-semibold text-gray-800">{{ $student->name }}</p>
                                                        <p class="text-xs font-mono text-gray-400">{{ $student->student_id_number }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $student->phone }}</td>
                                            <td class="px-3 py-3 text-sm align-top">
                                                <div class="flex flex-wrap gap-1">
                                                    @forelse ($student->studentServices as $studentService)
                                                        <x-badge color="blue">{{ $studentService->service->name }}</x-badge>
                                                    @empty
                                                        <span class="text-gray-400">&mdash;</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            @if (auth()->user()->isDirector())
                                                <td class="px-3 py-3 text-sm align-top font-semibold text-gray-800">₦{{ number_format($totalCharged, 2) }}</td>
                                            @endif
                                            <td class="px-3 py-3 text-sm align-top">
                                                <x-badge :color="$serviceAccent['color']">{{ __(match ($overallStatus) {
                                                    'paid' => 'Paid',
                                                    'part_payment' => 'Part Payment',
                                                    default => 'Unpaid',
                                                }) }}</x-badge>
                                            </td>
                                            <td class="px-3 py-3 text-sm align-top text-right">
                                                <a href="{{ route('students.show', $student) }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                                {{ __('No walk-in students yet.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $students->links('students.partials.pagination') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-100 text-gold-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clipboardIconPath }}" /></svg>
                            </span>
                            <h3 class="text-lg font-bold text-gray-900">{{ __('Student Records') }}</h3>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 print:hidden">
                            <a href="{{ route('students.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" /></svg>
                                {{ __('Export CSV') }}
                            </a>
                            <a href="{{ route('students.export-pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                {{ __('Download PDF') }}
                            </a>
                            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.07 48.07 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.054 48.054 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" /></svg>
                                {{ __('Print') }}
                            </button>
                        </div>
                    </div>

                    <div class="sm:hidden space-y-3">
                        @forelse ($students as $student)
                            @php
                                $accent = $statusAccent[$student->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                                $initials = collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                            @endphp
                            <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $accent['border'] }} p-4">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                    <div class="min-w-0">
                                        <span class="font-semibold text-gray-800 truncate block">{{ $student->name }}</span>
                                        <span class="text-xs font-mono text-gray-400">{{ $student->student_id_number }}</span>
                                    </div>
                                </div>
                                @if ($student->isCorporateSponsored())
                                    <div class="mt-1.5">
                                        <x-badge :color="$student->corporateCompany->hasOverdueInvoice() ? 'red' : 'amber'">{{ $student->corporateCompany->name }}</x-badge>
                                    </div>
                                @endif
                                <p class="mt-2 text-sm text-gray-600">{{ $student->email }}</p>
                                <p class="text-sm text-gray-600">{{ $student->phone }}</p>
                                <p class="mt-1 text-sm capitalize text-gray-600">{{ __('Course') }}: {{ $student->course_type }}</p>
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <x-badge :color="$accent['color']" class="capitalize">{{ $student->status }}</x-badge>
                                    @if ($student->courses->contains(fn ($enrolledCourse) => $enrolledCourse->pivot->status === 'locked'))
                                        <x-badge color="red">{{ __('Locked') }}</x-badge>
                                    @else
                                        <x-badge color="green">{{ __('Clear') }}</x-badge>
                                    @endif
                                    @if ($student->hasAppAccess())
                                        <x-badge :color="$student->user->pin_set_at ? 'green' : 'amber'">
                                            {{ $student->user->pin_set_at ? __('Active') : __('Pending first login') }}
                                        </x-badge>
                                    @else
                                        <x-badge color="gray">{{ __('Not Enabled') }}</x-badge>
                                    @endif
                                </div>
                                <div class="mt-3 flex items-center gap-4 border-t border-gray-100 pt-3">
                                    <a href="{{ route('students.show', $student) }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                    <a href="{{ route('students.edit', $student) }}" class="text-sm font-semibold text-gray-600 hover:underline">{{ __('Edit') }}</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="post" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this student?') }}');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('No students registered yet.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-3 py-3">#</th>
                                    <th class="px-3 py-3">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0" /></svg>
                                            {{ __('Student ID') }}
                                        </span>
                                    </th>
                                    <th class="px-3 py-3 sticky left-0 z-10 bg-navy">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                                            {{ __('Name') }}
                                        </span>
                                    </th>
                                    <th class="px-3 py-3">{{ __('Email') }}</th>
                                    <th class="px-3 py-3">{{ __('Phone') }}</th>
                                    <th class="px-3 py-3">{{ __('Course') }}</th>
                                    <th class="px-3 py-3">{{ __('Status') }}</th>
                                    <th class="px-3 py-3">{{ __('Payment') }}</th>
                                    <th class="px-3 py-3">{{ __('App Access') }}</th>
                                    <th class="px-3 py-3">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($students as $student)
                                    @php
                                        $accent = $statusAccent[$student->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                                        $initials = collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                    @endphp
                                    <tr class="border-l-4 {{ $accent['border'] }}">
                                        <td class="px-3 py-3 text-sm align-top text-gray-500">{{ $students->firstItem() + $loop->index }}</td>
                                        <td class="px-3 py-3 text-xs font-mono align-top text-gray-500">{{ $student->student_id_number }}</td>
                                        <td class="px-3 py-3 text-sm align-top sticky left-0 z-10 bg-white">
                                            <div class="flex items-center gap-2">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                                <div>
                                                    <span class="font-semibold text-gray-800">{{ $student->name }}</span>
                                                    @if ($student->isCorporateSponsored())
                                                        <div>
                                                            <x-badge :color="$student->corporateCompany->hasOverdueInvoice() ? 'red' : 'amber'">{{ $student->corporateCompany->name }}</x-badge>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $student->email }}</td>
                                        <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $student->phone }}</td>
                                        <td class="px-3 py-3 text-sm align-top capitalize text-gray-600">{{ $student->course_type }}</td>
                                        <td class="px-3 py-3 text-sm align-top">
                                            <x-badge :color="$accent['color']" class="capitalize">{{ $student->status }}</x-badge>
                                        </td>
                                        <td class="px-3 py-3 text-sm align-top">
                                            @if ($student->courses->contains(fn ($enrolledCourse) => $enrolledCourse->pivot->status === 'locked'))
                                                <x-badge color="red">{{ __('Locked') }}</x-badge>
                                            @else
                                                <x-badge color="green">{{ __('Clear') }}</x-badge>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-sm align-top">
                                            @if ($student->hasAppAccess())
                                                <x-badge :color="$student->user->pin_set_at ? 'green' : 'amber'">
                                                    {{ $student->user->pin_set_at ? __('Active') : __('Pending first login') }}
                                                </x-badge>
                                            @else
                                                <x-badge color="gray">{{ __('Not Enabled') }}</x-badge>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-sm align-top text-right">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('students.show', $student) }}" title="{{ __('View') }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500 hover:bg-gray-200 transition">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                                </a>
                                                <a href="{{ route('students.edit', $student) }}" title="{{ __('Edit') }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-gold-50 text-gold-600 hover:bg-gold-100 transition">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                                                </a>
                                                @if (auth()->user()->isAdmin())
                                                    <form method="post" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this student?') }}');">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" title="{{ __('Delete') }}" class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-6 text-center text-sm text-gray-500">
                                            {{ __('No students registered yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $students->links('students.partials.pagination') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
