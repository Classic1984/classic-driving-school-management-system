<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Instructors') }}
        </h2>
    </x-slot>

    @php
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
        $xCircleIconPath = 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $lockIconPath = 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Instructors') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage every instructor on staff') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('instructor-activity-report.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                        {{ __('View Activity Report') }}
                    </a>
                    @if (auth()->user()->canManageCourses())
                        <a href="{{ route('instructors.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            {{ __('Add Instructor') }}
                        </a>
                    @endif
                </div>
            </div>

            @if (session('status') === 'instructor-created')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Instructor registered successfully.') }}</p>
            @elseif (session('status') === 'instructor-updated')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Instructor updated successfully.') }}</p>
            @elseif (session('status') === 'instructor-deleted')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Instructor removed successfully.') }}</p>
            @endif

            @php
                $instructorStatCards = [
                    ['label' => 'Total Instructors', 'value' => $totalInstructors, 'path' => $personIconPath, 'theme' => 'dark'],
                    ['label' => 'Active', 'value' => $activeInstructors, 'path' => $checkCircleIconPath, 'theme' => 'green'],
                    ['label' => 'Inactive', 'value' => $inactiveInstructors, 'path' => $xCircleIconPath, 'theme' => 'light'],
                    ['label' => 'App Access', 'value' => $appAccessInstructors, 'path' => $lockIconPath, 'theme' => 'light'],
                ];

                $instructorStatThemes = [
                    'dark' => ['card' => 'bg-navy ring-1 ring-gold-500/30', 'icon_bg' => 'bg-gold-500', 'icon_color' => 'text-navy-900', 'divider' => 'bg-gold-400/50', 'value' => 'text-white', 'label' => 'text-navy-200'],
                    'light' => ['card' => 'bg-white ring-1 ring-gray-200', 'icon_bg' => '', 'icon_color' => 'text-navy-700', 'divider' => 'bg-gold-400', 'value' => 'text-gray-900', 'label' => 'text-gray-500'],
                    'green' => ['card' => 'bg-green-50 ring-1 ring-green-200', 'icon_bg' => 'bg-white', 'icon_color' => 'text-green-600', 'divider' => 'bg-green-300', 'value' => 'text-green-800', 'label' => 'text-green-700'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                @foreach ($instructorStatCards as $card)
                    @php
                        $theme = $instructorStatThemes[$card['theme']];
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
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                            {{ __('Instructor Records') }}
                        </span>
                        <span class="hidden sm:block h-0.5 flex-1 bg-gold-200"></span>
                    </div>

                    <form method="GET" action="{{ route('instructors.index') }}" class="flex items-center gap-2">
                        <div class="relative flex-1 sm:flex-none">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('Search instructors...') }}" class="w-full sm:w-64 rounded-full ring-1 ring-gray-300 border-0 pl-9 pr-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:ring-navy">
                        </div>
                        <button type="submit" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 hover:bg-navy-600 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        </button>
                    </form>
                </div>

                <div class="p-6">

                <div class="sm:hidden space-y-3">
                    @forelse ($instructors as $instructor)
                        @php
                            $initials = collect(explode(' ', $instructor->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                        @endphp
                        <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $instructor->status === 'active' ? 'border-green-500' : 'border-gray-300' }} p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                    <span class="font-semibold text-gray-800 truncate">{{ $instructor->name }}</span>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize shrink-0 {{ $instructor->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $instructor->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                    {{ $instructor->status }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600 break-all">{{ $instructor->email }}</p>
                            <p class="text-sm text-gray-600">{{ $instructor->phone }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <x-badge color="gray" class="capitalize">{{ $instructor->specialization }}</x-badge>
                                @if ($instructor->hasAppAccess())
                                    <x-badge :color="$instructor->user->pin_set_at ? 'green' : 'amber'">
                                        {{ $instructor->user->pin_set_at ? __('App Access Active') : __('Pending First Login') }}
                                    </x-badge>
                                @else
                                    <x-badge color="gray">{{ __('App Access Not Enabled') }}</x-badge>
                                @endif
                            </div>
                            <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                                <a href="{{ route('instructors.show', $instructor) }}" class="text-sm text-gold-600 hover:underline">{{ __('View') }}</a>
                                @if (auth()->user()->canManageCourses())
                                    <a href="{{ route('instructors.edit', $instructor) }}" class="text-sm text-gold-600 hover:underline">{{ __('Edit') }}</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form method="post" action="{{ route('instructors.destroy', $instructor) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this instructor?') }}');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-500">{{ __('No instructors registered yet.') }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                <th class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                        {{ __('Name') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3">{{ __('Email') }}</th>
                                <th class="px-3 py-3">{{ __('Phone') }}</th>
                                <th class="px-3 py-3">{{ __('Specialization') }}</th>
                                <th class="px-3 py-3">{{ __('Status') }}</th>
                                <th class="px-3 py-3">{{ __('App Access') }}</th>
                                <th class="px-3 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($instructors as $instructor)
                                @php
                                    $initials = collect(explode(' ', $instructor->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                @endphp
                                <tr class="border-l-4 {{ $instructor->status === 'active' ? 'border-green-500' : 'border-gray-300' }}">
                                    <td class="px-3 py-3 text-sm align-top">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                            <span class="font-semibold text-gray-800">{{ $instructor->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $instructor->email }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $instructor->phone }}</td>
                                    <td class="px-3 py-3 text-sm align-top capitalize text-gray-600">{{ $instructor->specialization }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $instructor->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $instructor->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                            {{ $instructor->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        @if ($instructor->hasAppAccess())
                                            <x-badge :color="$instructor->user->pin_set_at ? 'green' : 'amber'">
                                                {{ $instructor->user->pin_set_at ? __('Active') : __('Pending first login') }}
                                            </x-badge>
                                        @else
                                            <x-badge color="gray">{{ __('Not Enabled') }}</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('instructors.show', $instructor) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gold-100 hover:text-gold-600 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                            </a>
                                            @if (auth()->user()->canManageCourses() || auth()->user()->isAdmin())
                                                <div class="relative inline-block text-left" x-data="{ open: false }">
                                                    <button type="button" @click="open = !open" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gold-100 hover:text-gold-600 transition">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c.621 0 1.125-.504 1.125-1.125S12.621 4.5 12 4.5s-1.125.504-1.125 1.125S11.379 6.75 12 6.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 10.5 12 10.5s-1.125.504-1.125 1.125S11.379 12.75 12 12.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 16.5 12 16.5s-1.125.504-1.125 1.125S11.379 18.75 12 18.75Z" /></svg>
                                                    </button>
                                                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-10">
                                                        @if (auth()->user()->canManageCourses())
                                                            <a href="{{ route('instructors.edit', $instructor) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Edit') }}</a>
                                                        @endif
                                                        @if (auth()->user()->isAdmin())
                                                            <form method="post" action="{{ route('instructors.destroy', $instructor) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this instructor?') }}');">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Delete') }}</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No instructors registered yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $instructors->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
