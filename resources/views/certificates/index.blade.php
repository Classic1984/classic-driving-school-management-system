<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Certificates') }}
        </h2>
    </x-slot>

    @php
        $certificateIconPath = ['M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15', 'M9 12.75 11.25 15 15 9.75'];
        $clipboardIconPath = 'M9 4.5h6M9 4.5a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4.5M9 4.5H6.75A2.25 2.25 0 0 0 4.5 6.75v12A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-12A2.25 2.25 0 0 0 17.25 4.5H15M9 12.75l2.25 2.25L15 10.5';
        $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
        $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
        $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
        $chartBarIconPath = 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z';
        $documentPlusIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M12 15v3m1.5-1.5h-3M8.25 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h11.25c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
        $calendarPlainIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';

        $statCards = [
            ['label' => 'Total Certificates', 'value' => $totalCertificates, 'icon' => 'bg-navy text-gold-400', 'path' => $clipboardIconPath],
            ['label' => 'This Month', 'value' => $certificatesThisMonth, 'icon' => 'bg-indigo-50 text-indigo-600', 'path' => $calendarPlainIconPath],
            ['label' => 'Students Certified', 'value' => $studentsCertified, 'icon' => 'bg-blue-50 text-blue-600', 'path' => $personIconPath],
            ['label' => 'Courses Covered', 'value' => $coursesCovered, 'icon' => 'bg-green-50 text-green-600', 'path' => $academicCapIconPath],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            @foreach ($certificateIconPath as $path)
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                            @endforeach
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Certificates') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage and issue student certificates.') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('certificate-report.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $chartBarIconPath }}" /></svg>
                        {{ __('View Report') }}
                    </a>
                    <a href="{{ route('certificates.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $documentPlusIconPath }}" /></svg>
                        {{ __('Issue Certificate') }}
                    </a>
                </div>
            </div>

            @if (session('status') === 'certificate-created')
                <p class="text-sm font-medium text-green-600">{{ __('Certificate issued successfully.') }}</p>
            @elseif (session('status') === 'certificate-updated')
                <p class="text-sm font-medium text-green-600">{{ __('Certificate updated successfully.') }}</p>
            @elseif (session('status') === 'certificate-deleted')
                <p class="text-sm font-medium text-green-600">{{ __('Certificate removed successfully.') }}</p>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($statCards as $card)
                    <div class="flex items-center gap-3 bg-white ring-1 ring-gray-200 rounded-xl p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $card['icon'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['path'] }}" /></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xl font-extrabold text-gray-900 leading-tight">{{ $card['value'] }}</p>
                            <p class="mt-1 text-xs text-gray-500 whitespace-nowrap">{{ __($card['label']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clipboardIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Certificate Records') }}</h3>
                </div>

                <div class="p-6">
                <div class="sm:hidden space-y-3">
                    @forelse ($certificates as $certificate)
                        <div class="rounded-xl ring-1 ring-gray-200 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gold-50 text-gold-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            @foreach ($certificateIconPath as $path)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                                            @endforeach
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-mono text-xs font-semibold text-gray-800 truncate">{{ $certificate->certificate_number }}</p>
                                        <p class="text-sm text-gray-700 truncate">{{ $certificate->student->name }}</p>
                                    </div>
                                </div>
                                <x-badge color="green" class="shrink-0 inline-flex items-center gap-1">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                    {{ __('Issued') }}
                                </x-badge>
                            </div>

                            <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 text-sm">
                                <div>
                                    <dt class="text-xs text-gray-400">{{ __('Issue Date') }}</dt>
                                    <dd class="text-gray-700">{{ $certificate->issue_date->format('M j, Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-400">{{ __('Course') }}</dt>
                                    <dd class="text-gray-700">{{ $certificate->course->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-400">{{ __('Instructor') }}</dt>
                                    <dd class="text-gray-700">{{ $certificate->instructor?->name ?? '—' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-3 flex items-center gap-4 border-t border-gray-100 pt-3">
                                <a href="{{ route('certificates.show', $certificate) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('View') }}</a>
                                <a href="{{ route('certificates.edit', $certificate) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Edit') }}</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="post" action="{{ route('certificates.destroy', $certificate) }}" onsubmit="return confirm('{{ __('Are you sure you want to revoke this certificate?') }}');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">{{ __('Revoke') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-500">{{ __('No certificates issued yet.') }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gold-50/60 rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                                <th class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $clipboardIconPath }}" /></svg>
                                        {{ __('Certificate #') }}
                                    </span>
                                </th>
                                <th class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                        {{ __('Issue Date') }}
                                    </span>
                                </th>
                                <th class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                                        {{ __('Student') }}
                                    </span>
                                </th>
                                <th class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $academicCapIconPath }}" /></svg>
                                        {{ __('Course') }}
                                    </span>
                                </th>
                                <th class="px-4 py-3">{{ __('Instructor') }}</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($certificates as $certificate)
                                <tr>
                                    <td class="px-4 py-3 text-sm align-top">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gold-50 text-gold-500">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    @foreach ($certificateIconPath as $path)
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                                                    @endforeach
                                                </svg>
                                            </span>
                                            <span class="font-mono text-xs font-semibold text-gray-800">{{ $certificate->certificate_number }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm align-top">
                                        <p class="text-gray-800">{{ $certificate->issue_date->format('l, M j, Y') }}</p>
                                        <x-badge color="green" class="mt-1 inline-flex items-center gap-1">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
                                            {{ __('Issued') }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-sm align-top text-gray-800">{{ $certificate->student->name }}</td>
                                    <td class="px-4 py-3 text-sm align-top text-gray-600">{{ $certificate->course->name }}</td>
                                    <td class="px-4 py-3 text-sm align-top text-gray-600">{{ $certificate->instructor?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm align-top text-right">
                                        <div class="relative inline-block text-left" x-data="{ open: false }">
                                            <button type="button" @click="open = !open" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gold-50 text-gold-500 hover:bg-gold-100 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c.621 0 1.125-.504 1.125-1.125S12.621 4.5 12 4.5s-1.125.504-1.125 1.125S11.379 6.75 12 6.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 10.5 12 10.5s-1.125.504-1.125 1.125S11.379 12.75 12 12.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 16.5 12 16.5s-1.125.504-1.125 1.125S11.379 18.75 12 18.75Z" /></svg>
                                            </button>
                                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-10">
                                                <a href="{{ route('certificates.show', $certificate) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('View') }}</a>
                                                <a href="{{ route('certificates.edit', $certificate) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Edit') }}</a>
                                                @if (auth()->user()->isAdmin())
                                                    <form method="post" action="{{ route('certificates.destroy', $certificate) }}" onsubmit="return confirm('{{ __('Are you sure you want to revoke this certificate?') }}');">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Revoke') }}</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No certificates issued yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $certificates->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
