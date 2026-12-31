<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Theory Classes') }}
        </h2>
    </x-slot>

    @php
        $bookIconPath = 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $clockIconPath = 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $chartBarIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
        $usersIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $trashIconPath = 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0';
        $noSymbolIconPath = 'M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636';

        $todaysStatus = $todaysClassCancelled ? 'cancelled' : ($todaysClassExists ? 'held' : 'pending');
        $todaysStatusCard = match ($todaysStatus) {
            'cancelled' => ['label' => 'Cancelled', 'icon' => 'bg-red-100 text-red-600'],
            'held' => ['label' => 'Scheduled', 'icon' => 'bg-green-100 text-green-600'],
            default => ['label' => 'Not Yet Created', 'icon' => 'bg-gold-50 text-gold-500'],
        };

        $statCards = [
            ['label' => 'Total Classes', 'value' => $totalClasses, 'icon' => 'bg-navy text-gold-400', 'path' => $bookIconPath],
            ['label' => 'This Month', 'value' => $classesThisMonth, 'icon' => 'bg-indigo-50 text-indigo-600', 'path' => $calendarIconPath],
            ['label' => 'Avg Attendance', 'value' => $averageAttendance . '%', 'icon' => 'bg-blue-50 text-blue-600', 'path' => $chartBarIconPath],
            ['label' => "Today's Class", 'value' => $todaysStatusCard['label'], 'icon' => $todaysStatusCard['icon'], 'path' => $clockIconPath, 'small' => true],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Theory Classes') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Manage and track theory class sessions') }}</p>
                </div>
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                    <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $bookIconPath }}" /></svg>
                </span>
            </div>

            @if (session('status') === 'theory-class-created')
                <p class="text-sm font-medium text-green-600">{{ __("Today's class was created.") }}</p>
            @elseif (session('status') === 'theory-class-cancelled-today')
                <p class="text-sm font-medium text-gold-600">{{ __("Today's theory class is cancelled - see Theory Class Cancellations.") }}</p>
            @elseif (session('status') === 'theory-class-deleted')
                <p class="text-sm font-medium text-green-600">{{ __('Theory class deleted.') }}</p>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($statCards as $card)
                    <div class="flex items-center gap-3 bg-white ring-1 ring-gray-200 rounded-xl p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $card['icon'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['path'] }}" /></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="{{ ($card['small'] ?? false) ? 'text-base' : 'text-xl' }} font-extrabold text-gray-900 leading-tight">{{ $card['value'] }}</p>
                            <p class="mt-1 text-xs text-gray-500 whitespace-nowrap">{{ __($card['label']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (auth()->user()->canManageCourses() && ! $todaysClassExists && ! $todaysClassCancelled)
                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-gold-50 via-gold-50 to-white ring-1 ring-gold-100 p-6">
                    <svg class="pointer-events-none absolute -right-4 -bottom-4 h-28 w-28 text-gold-500 opacity-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>

                    <div class="relative flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <div class="flex flex-1 items-start gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gold-100 text-gold-600">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                            </span>
                            <div>
                                <h4 class="text-lg font-bold text-gold-900">{{ __('No class created for today') }}</h4>
                                <p class="mt-1 text-sm text-gold-800">
                                    {{ __("Today's class hasn't been created yet - it's normally auto-created at 8am. If the reminder run was missed, create it here instead.") }}
                                </p>
                            </div>
                        </div>

                        <form method="post" action="{{ route('theory-classes.create-today') }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="flex flex-col items-center justify-center gap-2 rounded-xl bg-navy hover:bg-navy-700 px-6 py-5 text-center transition">
                                <svg class="h-6 w-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                <span class="text-xs font-bold uppercase tracking-wide text-gold-400 leading-tight">{{ __("Create Today's Class") }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIconPath }}" /></svg>
                    <div>
                        <h3 class="text-base font-bold text-navy">{{ __('Class Roster History') }}</h3>
                    </div>
                </div>

                <div class="p-6">
                    <div class="sm:hidden space-y-3">
                        @forelse ($theoryClasses as $theoryClass)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-indigo-500">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-800 truncate">{{ $theoryClass->class_date->format('l, M j, Y') }}</p>
                                            <p class="text-xs text-gray-400">{{ $theoryClass->class_date->format('D') }}</p>
                                        </div>
                                    </div>
                                    @if ($theoryClass->class_date->isToday())
                                        <x-badge color="amber" class="shrink-0">{{ __('Today') }}</x-badge>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm text-gray-600">
                                    {{ __('Topic') }}: {{ $theoryClass->topic ?: '—' }}
                                    @if ($theoryClass->materials_path)
                                        <a href="{{ $theoryClass->materialsUrl() }}" target="_blank" title="{{ __('Lecture material') }}" class="ms-1 text-gray-400 hover:text-gold-600">📎</a>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">{{ __('Instructor') }}: {{ $theoryClass->instructor?->name ?? '—' }}</p>

                                <div class="mt-2 flex items-center gap-4">
                                    <span class="inline-flex items-center gap-1.5 text-sm text-green-600 font-bold">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                                        {{ $theoryClass->presentCount() }} {{ __('present') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-sm text-red-600 font-bold">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                        {{ $theoryClass->absentCount() }} {{ __('absent') }}
                                    </span>
                                    <span class="text-sm text-gray-500">{{ $theoryClass->attendancePercentage() }}%</span>
                                </div>

                                <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                                    <a href="{{ route('theory-classes.show', $theoryClass) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('View Roster') }}</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="post" action="{{ route('theory-classes.destroy', $theoryClass) }}" onsubmit="return confirm('{{ __('Delete this theory class and its attendance records? This cannot be undone.') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('No theory classes have been held yet.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-hidden rounded-xl ring-1 ring-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-navy">
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                        <th class="px-4 py-3">
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                                {{ __('Date') }}
                                            </span>
                                        </th>
                                        <th class="px-4 py-3">{{ __('Topic') }}</th>
                                        <th class="px-4 py-3">{{ __('Instructor') }}</th>
                                        <th class="px-4 py-3">{{ __('Present') }}</th>
                                        <th class="px-4 py-3">{{ __('Absent') }}</th>
                                        <th class="px-4 py-3">{{ __('Attendance') }}</th>
                                        <th class="px-4 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @forelse ($theoryClasses as $theoryClass)
                                        <tr class="hover:bg-gold-50/40 transition">
                                            <td class="px-4 py-3 text-sm align-top">
                                                <div class="flex items-center gap-2">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-indigo-500">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                                    </span>
                                                    <div>
                                                        <p class="font-semibold text-gray-800">
                                                            {{ $theoryClass->class_date->format('l, M j, Y') }}
                                                            @if ($theoryClass->class_date->isToday())
                                                                <x-badge color="amber" class="ms-1">{{ __('Today') }}</x-badge>
                                                            @endif
                                                        </p>
                                                        <p class="text-xs text-gray-400">{{ $theoryClass->class_date->format('D') }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm align-top text-gray-600">
                                                {{ $theoryClass->topic ?: '—' }}
                                                @if ($theoryClass->materials_path)
                                                    <a href="{{ $theoryClass->materialsUrl() }}" target="_blank" title="{{ __('Lecture material') }}" class="ms-1 text-gray-400 hover:text-gold-600">📎</a>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm align-top text-gray-600">{{ $theoryClass->instructor?->name ?? '—' }}</td>
                                            <td class="px-4 py-3 text-sm align-top">
                                                <div class="flex items-center gap-1.5 text-green-600 font-bold">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                                                    {{ $theoryClass->presentCount() }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm align-top">
                                                <div class="flex items-center gap-1.5 text-red-600 font-bold">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                                    {{ $theoryClass->absentCount() }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm align-top text-gray-600">{{ $theoryClass->attendancePercentage() }}%</td>
                                            <td class="px-4 py-3 text-sm align-top text-right whitespace-nowrap">
                                                <div class="flex items-center justify-end gap-2">
                                                    <a href="{{ route('theory-classes.show', $theoryClass) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gold-100 hover:text-gold-600 transition" title="{{ __('View Roster') }}">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                                    </a>
                                                    @if (auth()->user()->isAdmin())
                                                        <form method="post" action="{{ route('theory-classes.destroy', $theoryClass) }}" onsubmit="return confirm('{{ __('Delete this theory class and its attendance records? This cannot be undone.') }}');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-red-100 hover:text-red-600 transition" title="{{ __('Delete') }}">
                                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $trashIconPath }}" /></svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-10 text-center">
                                                <div class="flex flex-col items-center gap-2">
                                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-50 text-gray-300">
                                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $noSymbolIconPath }}" /></svg>
                                                    </span>
                                                    <p class="text-sm text-gray-500">{{ __('No theory classes have been held yet.') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        {{ $theoryClasses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
