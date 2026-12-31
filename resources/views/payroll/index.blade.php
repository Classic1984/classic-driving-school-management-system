<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payroll') }}
        </h2>
    </x-slot>

    @php
        $currencyIconPath = 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $usersIconPath = 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z';
        $playIconPath = 'M5.25 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.347c1.295.712 1.295 2.573 0 3.286l-11.54 6.347c-1.25.687-2.779-.217-2.779-1.643V5.653Z';
        $listIconPath = 'M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z';
    @endphp

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'salary-updated')
                <div class="rounded-lg bg-green-50 ring-1 ring-green-200 text-green-800 px-4 py-3 text-sm">{{ __('Salary updated.') }}</div>
            @elseif (session('status') === 'payroll-run-created')
                <div class="rounded-lg bg-green-50 ring-1 ring-green-200 text-green-800 px-4 py-3 text-sm">{{ __('Draft payroll run created — review it below before processing.') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                    <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $currencyIconPath }}" /></svg>
                </span>
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Payroll') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Set monthly salaries, then generate and process a payroll run each month') }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $usersIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Salary Roster') }}</h3>
                </div>

                <div class="p-6">
                    <div class="sm:hidden space-y-3">
                        @foreach ($roster as $person)
                            <form method="POST" action="{{ route('payroll.salaries.update') }}" class="rounded-xl ring-1 ring-gray-200 p-4 space-y-3">
                                @csrf
                                <input type="hidden" name="payee_type" value="{{ $person['type'] }}">
                                <input type="hidden" name="payee_id" value="{{ $person['id'] }}">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-800 truncate">{{ $person['name'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $person['role_or_status'] }}</p>
                                    </div>
                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 shrink-0">
                                        <input type="checkbox" name="active" value="1" @checked($person['active']) class="rounded ring-1 ring-gray-300 text-gold-600 focus:ring-gold-500">
                                        {{ __('On Payroll') }}
                                    </label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1 flex-1">
                                        <span class="text-gray-500">₦</span>
                                        <input type="number" name="monthly_amount" step="0.01" min="0" value="{{ $person['monthly_amount'] }}" class="w-full rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                    </div>
                                    <button type="submit" class="inline-flex items-center rounded-lg ring-1 ring-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">{{ __('Save') }}</button>
                                </div>
                            </form>
                        @endforeach
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Name') }}</th>
                                    <th class="px-4 py-3">{{ __('Role') }}</th>
                                    <th class="px-4 py-3">{{ __('Monthly Salary') }}</th>
                                    <th class="px-4 py-3">{{ __('On Payroll') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($roster as $person)
                                    <tr>
                                        <form method="POST" action="{{ route('payroll.salaries.update') }}" class="contents">
                                            @csrf
                                            <input type="hidden" name="payee_type" value="{{ $person['type'] }}">
                                            <input type="hidden" name="payee_id" value="{{ $person['id'] }}">
                                            <td class="px-4 py-3 text-sm text-gray-900 font-semibold whitespace-nowrap">{{ $person['name'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $person['role_or_status'] }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-1">
                                                    <span class="text-gray-500">₦</span>
                                                    <input type="number" name="monthly_amount" step="0.01" min="0" value="{{ $person['monthly_amount'] }}" class="w-32 rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="checkbox" name="active" value="1" @checked($person['active']) class="rounded ring-1 ring-gray-300 text-gold-600 focus:ring-gold-500">
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <button type="submit" class="inline-flex items-center rounded-lg ring-1 ring-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">{{ __('Save') }}</button>
                                            </td>
                                        </form>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $playIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Generate a Payroll Run') }}</h3>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('payroll.runs.store') }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <div>
                            <label for="month" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ __('Month') }}</label>
                            <input type="month" name="month" id="month" value="{{ now()->format('Y-m') }}" required class="rounded-lg ring-1 ring-gray-300 border-0 text-sm focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $playIconPath }}" /></svg>
                            {{ __('Generate Draft Run') }}
                        </button>
                    </form>
                    <p class="text-xs text-gray-500 mt-2">{{ __('Generating a run only snapshots who\'s active on the roster and what they\'re owed — it doesn\'t move any money. You review and process it on the next page.') }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2.5 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $listIconPath }}" /></svg>
                    <h3 class="text-base font-bold text-navy">{{ __('Payroll Runs') }}</h3>
                </div>

                <div class="p-6">
                    <div class="sm:hidden space-y-3">
                        @forelse ($runs as $run)
                            <div class="rounded-xl ring-1 ring-gray-200 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-gray-800">{{ $run->month->format('F Y') }}</p>
                                    <x-badge :color="$run->isPaid() ? 'green' : 'amber'" class="capitalize">{{ $run->status }}</x-badge>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">{{ trans_choice('{0} :count people|{1} :count person|[2,*] :count people', $run->items_count, ['count' => $run->items_count]) }}</p>
                                <div class="mt-2 border-t border-gray-100 pt-2">
                                    <a href="{{ route('payroll.runs.show', $run) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('View') }}</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500">{{ __('No payroll runs yet.') }}</p>
                        @endforelse
                    </div>

                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                    <th class="px-4 py-3">{{ __('Month') }}</th>
                                    <th class="px-4 py-3">{{ __('Status') }}</th>
                                    <th class="px-4 py-3">{{ __('People') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($runs as $run)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 font-semibold whitespace-nowrap">{{ $run->month->format('F Y') }}</td>
                                        <td class="px-4 py-3 text-sm"><x-badge :color="$run->isPaid() ? 'green' : 'amber'" class="capitalize">{{ $run->status }}</x-badge></td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $run->items_count }}</td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            <a href="{{ route('payroll.runs.show', $run) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('View') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">{{ __('No payroll runs yet.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
