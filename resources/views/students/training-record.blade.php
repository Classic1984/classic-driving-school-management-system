<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Training Log for :name', ['name' => $student->name]) }}
        </h2>
    </x-slot>

    @php
        $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $bookIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
        $phoneIconPath = 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z';
        $envelopeIconPath = 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75';
        $clipboardCheckIconPath = 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5';
        $plusIconPath = 'M12 4.5v15m7.5-7.5h-15';
        $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $tagIconPath = 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z';
        $carIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12';
        $clockIconPath = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $goldWave = '<svg class="pointer-events-none absolute inset-x-0 bottom-0 h-3 w-full text-gold-500/70" viewBox="0 0 400 12" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 6c50 6 100 6 150 0s100-6 150 0 100 6 100 6V12H0Z" /></svg>';
    @endphp

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-5">
                {!! $goldWave !!}
                <div class="relative flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500 text-navy-900">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clipboardCheckIconPath }}" /></svg>
                    </span>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Training Log for') }}</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $student->name }}</h3>
                    </div>
                </div>
            </div>

            @if (session('status') === 'training-logged')
                <p class="text-sm font-medium text-green-600">{{ __('Training logged successfully.') }}</p>
            @elseif (session('status') === 'attendance-updated')
                <p class="text-sm font-medium text-green-600">{{ __('Training login updated successfully.') }}</p>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative flex items-center gap-3 bg-navy-900 px-5 py-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-navy-900">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                    </span>
                    <h3 class="font-bold text-white">{{ __('Student Information') }}</h3>
                    {!! $goldWave !!}
                </div>

                <dl class="divide-y divide-gold-100 px-6">
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $idCardIconPath }}" /></svg>
                            {{ __('Student ID') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-mono font-semibold">{{ $student->student_id_number }}</dd>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                            {{ __('Name') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-semibold">{{ $student->name }}</dd>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            {{ __('Date of Birth') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-semibold">{{ optional($student->date_of_birth)->format('l, M j, Y') ?? '—' }}</dd>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                            {{ __('Course') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-semibold text-right">{{ $student->courses->pluck('name')->implode(', ') ?: '—' }}</dd>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $phoneIconPath }}" /></svg>
                            {{ __('Phone') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-semibold">{{ $student->phone }}</dd>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <dt class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $envelopeIconPath }}" /></svg>
                            {{ __('Email') }}
                        </dt>
                        <dd class="text-sm text-gray-900 font-semibold">{{ $student->email }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative flex items-center gap-3 bg-navy-900 px-5 py-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-navy-900">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                    </span>
                    <h3 class="font-bold text-white">{{ __('Training Log History') }}</h3>
                    {!! $goldWave !!}
                </div>

                @php $attendancesByDay = $student->attendances->groupBy(fn ($a) => $a->date->toDateString()); @endphp

                <div class="p-6">
                <div class="sm:hidden space-y-4">
                    @forelse ($attendancesByDay as $dayAttendances)
                        <div class="rounded-xl bg-gold-50/40 ring-1 ring-gold-200 p-3">
                            <div class="flex items-center gap-2 px-1 pb-2">
                                <svg class="h-4 w-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                <span class="text-sm font-bold text-navy-900">{{ $dayAttendances->first()->date->format('l, M j, Y') }}</span>
                            </div>
                            <div class="space-y-3">
                                @foreach ($dayAttendances as $attendance)
                                    <div class="rounded-xl bg-white ring-1 ring-gold-200 shadow-sm p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center gap-1.5 text-sm font-semibold text-gray-900">
                                                <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIconPath }}" /></svg>
                                                {{ $attendance->created_at->format('H:i') }} &middot; {{ $attendance->sessionPeriod() ?? '—' }}
                                            </span>
                                            @if ($attendance->type)
                                                <x-badge color="blue" class="capitalize">{{ $attendance->type }}</x-badge>
                                            @endif
                                        </div>
                                        <p class="mt-2 flex items-center gap-1.5 text-xs text-gray-500">
                                            {{ __('Duration') }}: {{ $attendance->duration ?? '—' }}
                                        </p>
                                        <p class="mt-1 flex items-center gap-1.5 text-sm text-gray-600">
                                            <svg class="h-3.5 w-3.5 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                            {{ __('Instructor') }}:
                                            @if ($attendance->instructor)
                                                {{ $attendance->instructor->name }}
                                            @else
                                                <x-badge color="gray">{{ __('None') }}</x-badge>
                                            @endif
                                        </p>
                                        <p class="mt-1 flex items-center gap-1.5 text-xs text-gray-500">
                                            <svg class="h-3.5 w-3.5 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $carIconPath }}" /></svg>
                                            {{ __('Vehicle') }}: {{ $attendance->vehicle?->name ?? '—' }} &middot; {{ __('Logged By') }}: {{ $attendance->loggedBy?->name ?? '—' }}
                                        </p>
                                        @if (auth()->user()->canManageCourses() || auth()->user()->isAdmin())
                                            <div class="mt-3 flex items-center gap-3 border-t border-gold-100 pt-2">
                                                @if (auth()->user()->canManageCourses())
                                                    <a href="{{ route('attendances.edit', $attendance) }}?redirect_to=training_record" class="inline-flex items-center gap-1 text-sm text-gold-600 hover:underline">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                                                        {{ __('Edit') }}
                                                    </a>
                                                    @if (auth()->user()->isAdmin())
                                                        <span class="h-3.5 w-px bg-gold-200"></span>
                                                    @endif
                                                @endif
                                                @if (auth()->user()->isAdmin())
                                                    <form method="post" action="{{ route('attendances.destroy', $attendance) }}" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to remove this training login?') }}');">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="inline-flex items-center gap-1 text-sm text-red-600 hover:underline">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                                            {{ __('Delete') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-500">{{ __('No training logins yet.') }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <th class="px-2 py-2">{{ __('S/N') }}</th>
                                <th class="px-2 py-2">{{ __('Time') }}</th>
                                <th class="px-2 py-2">{{ __('Session') }}</th>
                                <th class="px-2 py-2">{{ __('Type') }}</th>
                                <th class="px-2 py-2">{{ __('Duration') }}</th>
                                <th class="px-2 py-2">{{ __('Instructor') }}</th>
                                <th class="px-2 py-2">{{ __('Vehicle') }}</th>
                                <th class="px-2 py-2">{{ __('Logged By') }}</th>
                                <th class="px-2 py-2"></th>
                            </tr>
                        </thead>
                        @forelse ($attendancesByDay as $dayAttendances)
                            <tbody class="divide-y divide-gray-100">
                                <tr class="bg-gold-50/60">
                                    <td colspan="9" class="px-2 py-1.5 text-xs font-bold uppercase tracking-wider text-navy-900">
                                        {{ $dayAttendances->first()->date->format('l, M j, Y') }}
                                    </td>
                                </tr>
                                @php $rowNumber ??= 0; @endphp
                                @foreach ($dayAttendances as $attendance)
                                    @php $rowNumber++; @endphp
                                    <tr>
                                        <td class="px-2 py-2 text-sm">{{ $rowNumber }}</td>
                                        <td class="px-2 py-2 text-sm">{{ $attendance->created_at->format('H:i') }}</td>
                                        <td class="px-2 py-2 text-sm">{{ $attendance->sessionPeriod() ?? '—' }}</td>
                                        <td class="px-2 py-2 text-sm">
                                            @if ($attendance->type)
                                                <x-badge color="blue" class="capitalize">{{ $attendance->type }}</x-badge>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="px-2 py-2 text-sm">{{ $attendance->duration ?? '—' }}</td>
                                        <td class="px-2 py-2 text-sm">
                                            @if ($attendance->instructor)
                                                {{ $attendance->instructor->name }}
                                            @else
                                                <x-badge color="gray">{{ __('None') }}</x-badge>
                                            @endif
                                        </td>
                                        <td class="px-2 py-2 text-sm">{{ $attendance->vehicle?->name ?? '—' }}</td>
                                        <td class="px-2 py-2 text-sm">{{ $attendance->loggedBy?->name ?? '—' }}</td>
                                        <td class="px-2 py-2 text-sm text-right whitespace-nowrap space-x-2">
                                            @if (auth()->user()->canManageCourses())
                                                <a href="{{ route('attendances.edit', $attendance) }}?redirect_to=training_record" class="text-gold-600 hover:underline">{{ __('Edit') }}</a>
                                            @endif
                                            @if (auth()->user()->isAdmin())
                                                <form method="post" action="{{ route('attendances.destroy', $attendance) }}" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to remove this training login?') }}');">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @empty
                            <tbody>
                                <tr>
                                    <td colspan="9" class="px-2 py-3 text-sm text-gray-500">{{ __('No training logins yet.') }}</td>
                                </tr>
                            </tbody>
                        @endforelse
                    </table>
                </div>
                </div>
            </div>

            @if (auth()->user()->canManageCourses())
                @if ($student->courses->isNotEmpty())
                    <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                        <div class="relative bg-navy-900 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-navy-900">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plusIconPath }}" /></svg>
                                </span>
                                <div>
                                    <h3 class="font-bold text-white">{{ __('Log New Training Session') }}</h3>
                                    <p class="text-sm text-navy-200">{{ __("Add details of today's training") }}</p>
                                </div>
                            </div>
                            {!! $goldWave !!}
                        </div>

                        <div class="p-6">
                        <x-input-error class="mb-4" :messages="$errors->get('student_id')" />

                        <form method="post" action="{{ route('attendances.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="redirect_to_training_record" value="1">
                            <input type="hidden" name="date" value="{{ now()->toDateString() }}">
                            <input type="hidden" name="status" value="present">

                            <div>
                                <x-input-label for="record_course_id" class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                                    {{ __('Course') }}
                                </x-input-label>
                                <x-select id="record_course_id" name="course_id" class="mt-1 block w-full" required>
                                    @foreach ($student->courses as $enrolledCourse)
                                        <option value="{{ $enrolledCourse->id }}" @selected($loop->first)>{{ $enrolledCourse->name }}</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div>
                                <x-input-label for="record_type" class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tagIconPath }}" /></svg>
                                    {{ __('Type') }}
                                </x-input-label>
                                <x-select id="record_type" name="type" class="mt-1 block w-full">
                                    @foreach (['practical' => 'Practical', 'classroom' => 'Classroom'] as $value => $label)
                                        <option value="{{ $value }}" @selected($value === 'practical')>{{ __($label) }}</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div>
                                <x-input-label for="record_instructor_id" class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                    {{ __('Instructor') }}
                                </x-input-label>
                                <x-select id="record_instructor_id" name="instructor_id" class="mt-1 block w-full">
                                    <option value="">{{ __('None') }}</option>
                                    @foreach ($instructors as $availableInstructor)
                                        <option value="{{ $availableInstructor->id }}">{{ $availableInstructor->name }}</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div>
                                <x-input-label for="record_vehicle_id" class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $carIconPath }}" /></svg>
                                    {{ __('Vehicle') }}
                                </x-input-label>
                                <x-select id="record_vehicle_id" name="vehicle_id" class="mt-1 block w-full">
                                    <option value="">{{ __('None') }}</option>
                                    @foreach ($vehicles as $availableVehicle)
                                        <option value="{{ $availableVehicle->id }}">{{ $availableVehicle->name }} ({{ $availableVehicle->plate_number }})</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div class="sm:col-span-2">
                                <x-input-label for="record_duration" class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIconPath }}" /></svg>
                                    {{ __('Duration') }}
                                </x-input-label>
                                <x-select id="record_duration" name="duration" class="mt-1 block w-full">
                                    @foreach ([1 => '1 Day (Single Session)', 2 => '2 Days (Double Period / Saturday)', 3 => '3 Days (Sunday)'] as $value => $label)
                                        <option value="{{ $value }}">{{ __($label) }}</option>
                                    @endforeach
                                </x-select>
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-navy hover:bg-navy-700 ring-2 ring-gold-400/60 px-4 py-3 text-sm font-bold text-gold-400 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                                    {{ __('Save Training Log') }}
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-gray-500">{{ __('Enroll this student in a course before logging training.') }}</p>
                @endif
            @endif

            <div class="flex items-center gap-4">
                <a href="{{ route('enrolled-trainees.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white shadow-sm ring-1 ring-gray-300 hover:bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                    {{ __('Back to Enrolled Trainees') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
