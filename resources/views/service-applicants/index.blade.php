{{--
    Every Service Applicant on file - the "Total Service Applicants"
    drilldown from the Service Management dashboard. Rendered by
    ServiceApplicantController::index(). One applicant can hold several
    applications across categories (see service-applicants/show.blade.php),
    so this lists people, not applications.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Service Applicants') }}
        </h2>
    </x-slot>

    @php
        $userIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $userIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Service Applicants') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Everyone who has applied for a service, across every category') }}</p>
                    </div>
                </div>

                <a href="{{ route('service-management.index') }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('Back to Service Management') }}</a>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <form method="get" action="{{ route('service-applicants.index') }}" class="flex items-end gap-3 mb-6">
                    <div class="flex-1 max-w-sm">
                        <x-input-label for="search" :value="__('Search by name, phone, or email')" />
                        <x-text-input type="text" id="search" name="search" value="{{ $search }}" class="mt-1 block w-full" />
                    </div>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-navy hover:bg-navy-600 px-4 py-2 text-sm font-semibold text-white transition">
                        {{ __('Search') }}
                    </button>
                    @if ($search)
                        <a href="{{ route('service-applicants.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Reset') }}</a>
                    @endif
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gold-50/60 text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                                <th class="px-3 py-3">{{ __('Applicant') }}</th>
                                <th class="px-3 py-3">{{ __('Contact') }}</th>
                                <th class="px-3 py-3">{{ __('Applications') }}</th>
                                <th class="px-3 py-3">{{ __('Outstanding Balance') }}</th>
                                <th class="px-3 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($applicants as $applicant)
                                @php $outstanding = $applicant->totalOutstanding(); @endphp
                                <tr>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <p class="font-semibold text-gray-800">{{ $applicant->name }}</p>
                                        @if ($applicant->student)
                                            <p class="text-xs text-gray-400">{{ __('Also a student') }} ({{ $applicant->student->student_id_number }})</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">
                                        <p>{{ $applicant->phone }}</p>
                                        @if ($applicant->email)
                                            <p class="text-xs text-gray-400">{{ $applicant->email }}</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $applicant->applications_count }}</td>
                                    <td class="px-3 py-3 text-sm align-top font-semibold {{ $outstanding > 0 ? 'text-red-600' : 'text-gray-800' }}">₦{{ number_format($outstanding, 2) }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <a href="{{ route('service-applicants.show', $applicant) }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No service applicants yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $applicants->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
