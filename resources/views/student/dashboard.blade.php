<x-guest-layout>
    @php
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $banknotesIconPath = 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-9-10.5h16.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z';
        $shieldCheckIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
        $noSymbolIconPath = 'M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636';
    @endphp

    <div class="flex items-center gap-3 mb-6">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
            <svg class="h-6 w-6 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-lg font-extrabold text-gray-900 truncate">{{ __('Welcome, :name', ['name' => $student->name]) }}</p>
            <p class="text-sm font-mono text-gray-500">{{ $student->student_id_number }}</p>
        </div>
        <form method="post" action="{{ route('student.logout') }}">
            @csrf
            <x-secondary-button type="submit">{{ __('Log Out') }}</x-secondary-button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($enrollments as $row)
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-50">
                            <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                        </span>
                        <h3 class="text-sm font-bold text-gray-900 truncate">{{ $row['course']->name }}</h3>
                    </div>
                    <x-badge :color="match ($row['statusLabel']) {
                        'Registered' => 'gray',
                        'Locked' => 'red',
                        'Completed' => 'blue',
                        'Certified' => 'amber',
                        default => 'green',
                    }">{{ __($row['statusLabel']) }}</x-badge>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-2">
                    <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-2.5">
                        <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('Practical Training') }}</p>
                            <p class="text-sm font-bold text-gray-900">{{ __(':attended of :total days', ['attended' => $row['attendedDays'], 'total' => $row['totalDays']]) }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2 rounded-lg bg-gray-50 p-2.5">
                        <svg class="h-4 w-4 text-gold-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $banknotesIconPath }}" /></svg>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('Balance Owed') }}</p>
                            <p class="text-sm font-bold text-gray-900">₦{{ number_format($row['balance'], 2) }}</p>
                        </div>
                    </div>
                </div>

                @if ($row['enrollment']->status === 'locked')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $row['enrollment']->lockedReasonLabel() }}</p>
                @endif

                @if ($row['certificate'])
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="h-4 w-4 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $shieldCheckIconPath }}" /></svg>
                            <p class="text-xs text-gray-500 truncate">{{ __('Certificate') }}: <span class="font-mono text-gray-700">{{ $row['certificate']->certificate_number }}</span></p>
                        </div>
                        <a href="{{ $row['certificate']->verificationUrl() }}" class="shrink-0 text-xs font-bold text-gold-600 hover:text-gold-700" target="_blank" rel="noopener">{{ __('Verify Certificate') }}</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-50 text-gray-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                </span>
                <p class="mt-2 text-sm text-gray-500">{{ __('No course enrollments on file yet.') }}</p>
            </div>
        @endforelse

        <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-50">
                    <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                </span>
                <h3 class="text-sm font-bold text-gray-900">{{ __('Theory Class Progress') }}</h3>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded-lg bg-gray-50 p-2.5">
                    <p class="text-xs text-gray-500">{{ __('Classes Attended') }}</p>
                    <p class="text-sm font-bold text-gray-900">{{ $theoryProgress['classes_attended'] }} / {{ $theoryProgress['classes_expected'] }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 p-2.5">
                    <p class="text-xs text-gray-500">{{ __('Attendance') }}</p>
                    <p class="text-sm font-bold text-gray-900">{{ $theoryProgress['attendance_percentage'] }}%</p>
                </div>
                <div class="rounded-lg bg-gray-50 p-2.5">
                    <p class="text-xs text-gray-500">{{ __('Average Score') }}</p>
                    <p class="text-sm font-bold text-gray-900">{{ $theoryProgress['average_score'] ?? '—' }}</p>
                </div>
                <div class="rounded-lg bg-gray-50 p-2.5">
                    <p class="text-xs text-gray-500">{{ __('Topics Completed') }}</p>
                    <p class="text-sm font-bold text-gray-900">{{ $theoryProgress['topics_completed'] }}</p>
                </div>
            </div>

            @if ($theoryProgress['outstanding_topics']->isNotEmpty())
                <p class="mt-3 text-xs text-gray-500">
                    {{ __('Missed topics to catch up on') }}: {{ $theoryProgress['outstanding_topics']->implode(', ') }}
                </p>
            @endif
        </div>
    </div>
</x-guest-layout>
