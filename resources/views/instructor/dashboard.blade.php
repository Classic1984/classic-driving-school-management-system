<x-guest-layout>
    @php
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
        $noSymbolIconPath = 'M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636';
        $documentTextIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
        $exclamationTriangleIconPath = 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z';
        $moonIconPath = 'M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z';
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                <svg class="h-6 w-6 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
            </span>
            <div>
                <p class="text-lg font-extrabold text-gray-900">{{ __('Welcome, :name', ['name' => $instructor->name]) }}</p>
                <p class="text-sm text-gray-500">{{ now()->format('l, M j, Y') }}</p>
            </div>
        </div>
        <form method="post" action="{{ route('instructor.logout') }}">
            @csrf
            <x-secondary-button type="submit">{{ __('Log Out') }}</x-secondary-button>
        </form>
    </div>

    @if (session('status') === 'attendance-logged')
        <div class="mb-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3">
            <svg class="h-5 w-5 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
            <p class="text-sm font-medium text-green-700">{{ __('Attendance logged.') }}</p>
        </div>
    @elseif (session('status') === 'theory-attendance-saved')
        <div class="mb-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3">
            <svg class="h-5 w-5 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
            <p class="text-sm font-medium text-green-700">{{ __('Attendance saved.') }}</p>
        </div>
    @elseif (session('status') === 'assessment-request-submitted')
        <div class="mb-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3">
            <svg class="h-5 w-5 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
            <p class="text-sm font-medium text-green-700">{{ __('Assessment recommendation submitted for Director confirmation.') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3">
            <div class="flex items-center gap-2 mb-1">
                <svg class="h-5 w-5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $exclamationTriangleIconPath }}" /></svg>
                <p class="text-sm font-bold text-red-700">{{ __('Please fix the following') }}:</p>
            </div>
            @foreach ($errors->all() as $error)
                <p class="text-sm text-red-600 ml-7">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-4">
        <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-50">
                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                </span>
                <h3 class="text-sm font-bold text-gray-900">{{ __("Today's Theory Class") }}</h3>
            </div>
            @if ($todaysTheoryClass)
                <p class="text-sm text-gray-800 font-medium">{{ $todaysTheoryClass->topic }}</p>
                <p class="text-xs text-gray-500 mt-0.5 mb-3">
                    {{ __('Starts at') }}
                    {{ $todaysTheoryClass->start_time ? \Carbon\Carbon::createFromFormat('H:i', $todaysTheoryClass->start_time)->format('g:i A') : __('Time TBA') }}
                </p>

                @if ($theoryRoster->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No students expected today.') }}</p>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($theoryRoster as $row)
                            <div class="py-2 flex items-center justify-between gap-3 text-sm">
                                <span class="font-medium text-gray-800">{{ $row['student']->name }}</span>
                                <form method="post" action="{{ route('instructor.theory-attendance.store', $todaysTheoryClass) }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $row['student']->id }}">
                                    <select name="status" class="text-xs rounded-md border-0 ring-1 ring-gray-300 focus:ring-gold-500 py-1">
                                        @foreach (['present', 'absent', 'late', 'excused'] as $status)
                                            <option value="{{ $status }}" @selected(optional($row['attendance'])->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="inline-flex items-center rounded-md bg-gold-500 hover:bg-gold-600 px-2.5 py-1 text-xs font-bold text-navy transition">{{ __('Save') }}</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <p class="text-sm text-gray-500">{{ __("No theory class assigned to you today.") }}</p>
            @endif
        </div>

        @if (now()->isSunday())
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4 flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $moonIconPath }}" /></svg>
                </span>
                <p class="text-sm text-gray-500">{{ __('The school is closed on Sundays - no practical training expected today.') }}</p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl bg-green-700 p-4 text-white">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                    </span>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-green-100">{{ __('Present') }}</p>
                    <p class="text-2xl font-extrabold tabular-nums">{{ $presentToday->count() }}</p>
                </div>
                <div class="rounded-xl bg-red-700 p-4 text-white">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                    </span>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-red-100">{{ __('Absent') }}</p>
                    <p class="text-2xl font-extrabold tabular-nums">{{ $absentToday->count() }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-50">
                        <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkCircleIconPath }}" /></svg>
                    </span>
                    <h3 class="text-sm font-bold text-gray-900">{{ __('Present Today') }}</h3>
                </div>
                @if ($presentToday->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No one has checked in yet today.') }}</p>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($presentToday as $attendance)
                            <div class="py-2 text-sm">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-medium text-gray-800">{{ $attendance->student->name }}</span>
                                    <span class="text-xs text-gray-500 whitespace-nowrap">{{ $attendance->created_at->format('g:i A') }}</span>
                                </div>
                                <p class="text-xs text-gray-500">{{ $attendance->course->name }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-50">
                        <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                    </span>
                    <h3 class="text-sm font-bold text-gray-900">{{ __('Absent Today') }}</h3>
                </div>
                @if ($absentToday->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('Everyone expected today has checked in.') }}</p>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($absentToday as $enrollment)
                            <div class="py-2 flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <span class="font-medium text-gray-800">{{ $enrollment->student->name }}</span>
                                    <span class="text-gray-500"> — {{ $enrollment->course->name }}</span>
                                </div>
                                <form method="post" action="{{ route('instructor.attendance.store') }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $enrollment->student->id }}">
                                    <input type="hidden" name="course_id" value="{{ $enrollment->course->id }}">
                                    <select name="status" class="text-xs rounded-md border-0 ring-1 ring-gray-300 focus:ring-gold-500 py-1">
                                        <option value="present">{{ __('Present') }}</option>
                                        <option value="late">{{ __('Late') }}</option>
                                        <option value="excused">{{ __('Excused') }}</option>
                                        <option value="absent">{{ __('Absent') }}</option>
                                    </select>
                                    <button type="submit" class="inline-flex items-center rounded-md bg-gold-500 hover:bg-gold-600 px-2.5 py-1 text-xs font-bold text-navy transition">{{ __('Save') }}</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if ($awaitingAssessment->isNotEmpty())
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-50">
                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentTextIconPath }}" /></svg>
                    </span>
                    <h3 class="text-sm font-bold text-gray-900">{{ __('Awaiting Final Assessment') }}</h3>
                </div>
                <p class="text-xs text-gray-500 mb-3">{{ __('Training is complete for these students. Your recommendation is confirmed by a Director before a certificate is issued.') }}</p>
                <div class="divide-y divide-gray-100">
                    @foreach ($awaitingAssessment as $row)
                        <div class="py-3 text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-medium text-gray-800">{{ $row['enrollment']->student->name }}</span>
                                <span class="text-xs text-gray-500">{{ $row['enrollment']->course->name }}</span>
                            </div>

                            @if ($row['pendingRequest'])
                                <p class="mt-1 text-xs text-gold-600">
                                    {{ __('Recommended :result — awaiting Director confirmation.', ['result' => ucfirst($row['pendingRequest']->result)]) }}
                                </p>
                            @else
                                <form method="post" action="{{ route('instructor.assessment-request.store', $row['enrollment']) }}" class="mt-2 flex flex-wrap items-center gap-2">
                                    @csrf
                                    <select name="result" class="text-xs rounded-md border-0 ring-1 ring-gray-300 focus:ring-gold-500 py-1">
                                        <option value="pass">{{ __('Pass') }}</option>
                                        <option value="fail">{{ __('Fail') }}</option>
                                    </select>
                                    <input type="number" name="score" min="0" max="100" placeholder="{{ __('Score') }}" class="text-xs rounded-md border-0 ring-1 ring-gray-300 focus:ring-gold-500 py-1 w-20">
                                    <button type="submit" class="inline-flex items-center rounded-md bg-gold-500 hover:bg-gold-600 px-2.5 py-1 text-xs font-bold text-navy transition">{{ __('Submit') }}</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-guest-layout>
