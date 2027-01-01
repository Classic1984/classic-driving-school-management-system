<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Courses') }}
        </h2>
    </x-slot>

    @php
        $statusAccent = [
            'active' => ['color' => 'green', 'border' => 'border-green-500', 'dot' => 'bg-green-500'],
            'inactive' => ['color' => 'gray', 'border' => 'border-gray-300', 'dot' => 'bg-gray-400'],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Courses') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage every training programme this school offers') }}</p>
                    </div>
                </div>

                @if (auth()->user()->canManageCourses())
                    <a href="{{ route('courses.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        {{ __('Add Course') }}
                    </a>
                @endif
            </div>

            @if (session('status') === 'course-created')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Course created successfully.') }}</p>
            @elseif (session('status') === 'course-updated')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Course updated successfully.') }}</p>
            @elseif (session('status') === 'course-deleted')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Course removed successfully.') }}</p>
            @endif

            @php
                $stackIconPath = 'M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3';
                $peopleIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
                $userCircleIconPath = 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
                $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';

                $courseStatCards = [
                    ['label' => 'Total Courses', 'value' => $courseStats['total'], 'path' => $stackIconPath, 'theme' => 'dark'],
                    ['label' => 'Total Students', 'value' => $courseStats['total_students'], 'path' => $peopleIconPath, 'theme' => 'light'],
                    ['label' => 'Instructors', 'value' => $courseStats['instructors'], 'path' => $userCircleIconPath, 'theme' => 'light'],
                    ['label' => 'Active Courses', 'value' => $courseStats['active'], 'path' => $checkCircleIconPath, 'theme' => 'green'],
                ];

                $courseStatThemes = [
                    'dark' => ['card' => 'bg-navy ring-1 ring-gold-500/30', 'icon_bg' => 'bg-gold-500', 'icon_color' => 'text-navy-900', 'divider' => 'bg-gold-400/50', 'value' => 'text-white', 'label' => 'text-navy-200'],
                    'light' => ['card' => 'bg-white ring-1 ring-gray-200', 'icon_bg' => '', 'icon_color' => 'text-navy-700', 'divider' => 'bg-gold-400', 'value' => 'text-gray-900', 'label' => 'text-gray-500'],
                    'green' => ['card' => 'bg-green-50 ring-1 ring-green-200', 'icon_bg' => 'bg-white', 'icon_color' => 'text-green-600', 'divider' => 'bg-green-300', 'value' => 'text-green-800', 'label' => 'text-green-700'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                @foreach ($courseStatCards as $card)
                    @php
                        $theme = $courseStatThemes[$card['theme']];
                    @endphp
                    <div class="flex items-center gap-3 sm:gap-4 rounded-2xl {{ $theme['card'] }} p-4 sm:p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $theme['icon_bg'] }} {{ $theme['icon_color'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['path'] }}" /></svg>
                        </span>
                        <span class="hidden sm:block h-10 w-1 shrink-0 rounded-full {{ $theme['divider'] }}"></span>
                        <div class="min-w-0">
                            <p class="text-2xl font-extrabold {{ $theme['value'] }} leading-none">{{ $card['value'] }}</p>
                            <p class="mt-1.5 text-xs font-semibold {{ $theme['label'] }} whitespace-nowrap">{{ __($card['label']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 pt-6">
                    <div class="flex items-center gap-3 sm:flex-1 sm:min-w-0">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-500 px-4 py-2 text-xs font-bold uppercase tracking-widest text-navy-900 whitespace-nowrap">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-1.519-3.75L12 17.25m0 0-1.481-3.75M12 17.25V21m-7.5-3.75h15A2.25 2.25 0 0 0 21 15V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75v8.5a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                            {{ __('Course Records') }}
                        </span>
                        <span class="hidden sm:block h-0.5 flex-1 bg-gold-200"></span>
                    </div>

                    <form method="GET" action="{{ route('courses.index') }}" class="flex items-center gap-2">
                        <div class="relative flex-1 sm:flex-none">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search courses...') }}" class="w-full sm:w-64 rounded-full ring-1 ring-gray-300 border-0 pl-9 pr-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:ring-navy">
                        </div>
                        <button type="submit" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 hover:bg-navy-600 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                        </button>
                    </form>
                </div>

                <div class="p-6">

                <div class="sm:hidden space-y-3">
                    @forelse ($courses as $course)
                        @php
                            $accent = $statusAccent[$course->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                        @endphp
        <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $accent['border'] }} p-4">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-gray-800">{{ $course->name }}</p>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('courses.show', $course) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gold-100 hover:text-gold-600 transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                    </a>
                                    @include('courses.partials.actions-dropdown', ['course' => $course])
                                </div>
                            </div>
                            <p class="text-xs capitalize text-gray-500 mt-0.5">{{ $course->course_type }} &middot; {{ $course->duration_hours }}h</p>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <x-badge :color="$course->isWeekend() ? 'amber' : 'blue'" class="capitalize">{{ $course->schedule }}</x-badge>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $accent['color'] === 'green' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}"></span>
                                    {{ $course->status }}
                                </span>
                            </div>

                            <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Fee') }}</p>
                                    <p class="font-semibold text-gray-800">₦{{ number_format($course->fee, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Students') }}</p>
                                    <p class="text-gray-600">{{ $course->students->count() }}</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-500">{{ __('Instructors') }}</p>
                                    <p class="text-gray-600">{{ $course->instructors->pluck('name')->join(', ') ?: '—' }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl ring-1 ring-gray-200 p-6 text-center text-sm text-gray-500">
                            {{ __('No courses created yet.') }}
                        </div>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            @php
                                $courseTypeIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
                                $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
                                $clockIconPath = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
                                $tagIconPath = 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z';
                                $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
                                $peopleIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
                                $activityIconPath = 'M3.75 12h3l2.25-7.5 4.5 15L15.75 12h4.5';
                            @endphp
                            <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                <th class="px-3 py-3 whitespace-nowrap">#</th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $courseTypeIconPath }}" /></svg>
                                        {{ __('Course Name') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $courseTypeIconPath }}" /></svg>
                                        {{ __('Type') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                        {{ __('Schedule') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIconPath }}" /></svg>
                                        {{ __('Duration') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                                        {{ __('Fee (₦)') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                        {{ __('Instructors') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $peopleIconPath }}" /></svg>
                                        {{ __('Students') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $activityIconPath }}" /></svg>
                                        {{ __('Status') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3 whitespace-nowrap">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($courses as $course)
                                @php
                                    $accent = $statusAccent[$course->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                                @endphp
                                <tr class="border-l-4 {{ $accent['border'] }}">
                                    <td class="px-3 py-3 text-sm align-top text-gray-500">{{ $courses->firstItem() + $loop->index }}</td>
                                    <td class="px-3 py-3 text-sm align-top font-semibold text-gray-800 whitespace-nowrap">{{ $course->name }}</td>
                                    <td class="px-3 py-3 text-sm align-top capitalize text-gray-600">{{ $course->course_type }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$course->isWeekend() ? 'amber' : 'blue'" class="capitalize">{{ $course->schedule }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $course->duration_hours }}h</td>
                                    <td class="px-3 py-3 text-sm align-top font-semibold text-gray-800">₦{{ number_format($course->fee, 2) }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $course->instructors->pluck('name')->join(', ') ?: '—' }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $course->students->count() }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $accent['color'] === 'green' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}"></span>
                                            {{ $course->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('courses.show', $course) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gold-100 hover:text-gold-600 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                            </a>
                                            @include('courses.partials.actions-dropdown', ['course' => $course])
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No courses created yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $courses->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
