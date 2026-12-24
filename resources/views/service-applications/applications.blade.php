{{--
    The drilldown behind the Service Management dashboard's "Total
    Applications"/"Completed"/"Pending"/"Total Service Revenue"/"Total
    Outstanding" tiles - every application row across every live category,
    not scoped to one the way ServiceApplicationController::applicants()
    is. Rendered by ServiceManagementDashboardController::applications().
    Each row is the same plain-array shape described in
    App\Services\ServiceApplicationRows, with an added 'category' key.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Service Applications') }}
        </h2>
    </x-slot>

    @php
        $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
        $paymentStatusAccent = [
            'paid' => ['color' => 'green', 'border' => 'border-green-500'],
            'part_payment' => ['color' => 'amber', 'border' => 'border-gold-500'],
            'unpaid' => ['color' => 'red', 'border' => 'border-red-500'],
        ];
        $categoryLabels = \App\Models\ServiceApplication::CATEGORIES;
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $idCardIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('All Service Applications') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Every service application, across every category') }}</p>
                    </div>
                </div>

                <a href="{{ route('service-management.index') }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('Back to Service Management') }}</a>
            </div>

            @if ($completed !== null || $outstanding)
                <div class="mb-4 flex items-center gap-2 text-sm text-gray-600">
                    <span>{{ __('Showing') }}:</span>
                    @if ($completed !== null)
                        <x-badge color="blue">{{ $completed ? __('Completed') : __('Pending') }}</x-badge>
                    @endif
                    @if ($outstanding)
                        <x-badge color="red">{{ __('Outstanding Balance') }}</x-badge>
                    @endif
                    <a href="{{ route('service-management.applications') }}" class="text-gold-600 hover:underline">{{ __('Clear') }}</a>
                </div>
            @endif

            <div class="bg-gold-50/40 ring-1 ring-gold-200 border-l-4 border-gold-500 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('Filter Applications') }}</h3>

                <form method="get" action="{{ route('service-management.applications') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <x-input-label for="category" :value="__('Category')" />
                        <x-select id="category" name="category" class="mt-1 block w-full">
                            <option value="">{{ __('All') }}</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected($category === $value)>{{ __($categoryLabels[$value]) }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-input-label for="period" :value="__('Period')" />
                        <x-select id="period" name="period" class="mt-1 block w-full">
                            @foreach (['all_time' => 'All Time', 'today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $value => $label)
                                <option value="{{ $value }}" @selected($period === $value)>{{ __($label) }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div>
                        <x-input-label for="date" :value="__('Specific Date')" />
                        <x-text-input type="date" id="date" name="date" value="{{ $date }}" max="{{ now()->format('Y-m-d') }}" class="mt-1 block w-full" />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Overrides Period when set.') }}</p>
                    </div>

                    <div>
                        <x-input-label for="source" :value="__('Source')" />
                        <x-select id="source" name="source" class="mt-1 block w-full">
                            <option value="">{{ __('All') }}</option>
                            <option value="walk_in" @selected($source === 'walk_in')>{{ __('Service Applicant') }}</option>
                            <option value="existing_student" @selected($source === 'existing_student')>{{ __('Existing Student') }}</option>
                        </x-select>
                    </div>

                    <div class="flex items-end gap-4">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-navy hover:bg-navy-600 px-4 py-2 text-sm font-semibold text-white transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                            {{ __('Apply Filters') }}
                        </button>
                        <a href="{{ route('service-management.applications') }}" class="text-sm text-gray-600 hover:underline">{{ __('Reset') }}</a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gold-50/60 rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                                <th class="px-3 py-3">{{ __('Applicant') }}</th>
                                <th class="px-3 py-3">{{ __('Category') }}</th>
                                <th class="px-3 py-3">{{ __('Source') }}</th>
                                <th class="px-3 py-3">{{ __('Date') }}</th>
                                @if (auth()->user()->isDirector())
                                    <th class="px-3 py-3">{{ __('Price') }}</th>
                                @endif
                                <th class="px-3 py-3">{{ __('Payment') }}</th>
                                <th class="px-3 py-3">{{ __('Status') }}</th>
                                <th class="px-3 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($applications as $row)
                                @php
                                    $paymentAccent = $paymentStatusAccent[$row['payment_status']];
                                    $initials = collect(explode(' ', $row['name']))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                @endphp
                                <tr class="border-l-4 {{ $paymentAccent['border'] }}">
                                    <td class="px-3 py-3 text-sm align-top">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                            <div>
                                                <p class="font-semibold text-gray-800">{{ $row['name'] }}</p>
                                                <p class="text-xs font-mono text-gray-400">{{ $row['identifier'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ __($categoryLabels[$row['category']]) }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$row['source'] === 'walk_in' ? 'gray' : 'blue'">{{ $row['source'] === 'walk_in' ? __('Service Applicant') : __('Existing Student') }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $row['created_at']->format('M j, Y') }}</td>
                                    @if (auth()->user()->isDirector())
                                        <td class="px-3 py-3 text-sm align-top font-semibold text-gray-800">₦{{ number_format($row['price'], 2) }}</td>
                                    @endif
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$paymentAccent['color']">{{ __(ucwords(str_replace('_', ' ', $row['payment_status']))) }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$row['status_color']">{{ $row['status_label'] }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <a href="{{ $row['view_url'] }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('View') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No applications yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
