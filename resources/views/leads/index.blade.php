<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Leads') }}
        </h2>
    </x-slot>

    @php
        $statusAccent = [
            'new' => ['color' => 'blue', 'border' => 'border-blue-500'],
            'contacted' => ['color' => 'amber', 'border' => 'border-gold-500'],
            'converted' => ['color' => 'green', 'border' => 'border-green-500'],
            'lost' => ['color' => 'gray', 'border' => 'border-gray-300'],
        ];

        $userIconPath = 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.769Z';
        $sparkleIconPath = 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z';
        $phoneIconPath = 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z';
        $checkBadgeIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';

        $statCards = [
            ['label' => 'Total Inquiries', 'value' => $totalLeads, 'icon' => 'bg-navy text-gold-400', 'path' => $userIconPath],
            ['label' => 'New', 'value' => $newLeads, 'icon' => 'bg-blue-50 text-blue-600', 'path' => $sparkleIconPath],
            ['label' => 'Contacted', 'value' => $contactedLeads, 'icon' => 'bg-gold-50 text-gold-600', 'path' => $phoneIconPath],
            ['label' => 'Converted', 'value' => $convertedLeads, 'icon' => 'bg-green-50 text-green-600', 'path' => $checkBadgeIconPath],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $userIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Leads') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Track every enquiry and follow up before it goes cold') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('lead-conversion-report.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                        {{ __('View Conversion Report') }}
                    </a>
                    <a href="{{ route('leads.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        {{ __('Log an Inquiry') }}
                    </a>
                </div>
            </div>

            @if (session('status') === 'lead-created')
                <p class="text-sm font-medium text-green-600">{{ __('Inquiry logged successfully.') }}</p>
            @elseif (session('status') === 'lead-updated')
                <p class="text-sm font-medium text-green-600">{{ __('Inquiry updated successfully.') }}</p>
            @elseif (session('status') === 'lead-deleted')
                <p class="text-sm font-medium text-green-600">{{ __('Inquiry removed successfully.') }}</p>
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
                <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $userIconPath }}" /></svg>
                        <h3 class="text-base font-bold text-navy">{{ __('Inquiry Records') }}</h3>
                    </div>
                    <form method="get" action="{{ route('leads.index') }}">
                        <x-select name="status" onchange="this.form.submit()" class="text-sm">
                            <option value="">{{ __('All Statuses') }}</option>
                            @foreach (\App\Models\Lead::STATUSES as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ __($label) }}</option>
                            @endforeach
                        </x-select>
                    </form>
                </div>

                <div class="p-6">
                <div class="sm:hidden space-y-3">
                    @forelse ($leads as $lead)
                        @php
                            $accent = $statusAccent[$lead->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                            $initials = collect(explode(' ', $lead->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                        @endphp
                        <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $accent['border'] }} p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-800 truncate">{{ $lead->name }}</p>
                                        <p class="text-xs text-gray-400 truncate">{{ $lead->phone }}</p>
                                    </div>
                                </div>
                                <x-badge :color="$accent['color']" class="shrink-0">{{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}</x-badge>
                            </div>

                            <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 text-sm">
                                <div>
                                    <dt class="text-xs text-gray-400">{{ __('Course Interested In') }}</dt>
                                    <dd class="text-gray-700">{{ $lead->course_interested ?: '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-400">{{ __('Source') }}</dt>
                                    <dd class="text-gray-700">{{ $lead->source ?: '—' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-3 flex items-center gap-4 border-t border-gray-100 pt-3">
                                <a href="{{ route('leads.edit', $lead) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">{{ __('Edit') }}</a>
                                <form method="post" action="{{ route('leads.destroy', $lead) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this inquiry?') }}');">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">{{ __('Delete') }}</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-500">{{ __('No inquiries logged yet.') }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gold-50/60 rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-800">
                                <th class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                                        {{ __('Name') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3">{{ __('Phone') }}</th>
                                <th class="px-3 py-3">{{ __('Course Interested In') }}</th>
                                <th class="px-3 py-3">{{ __('Source') }}</th>
                                <th class="px-3 py-3">{{ __('Status') }}</th>
                                <th class="px-3 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($leads as $lead)
                                @php
                                    $accent = $statusAccent[$lead->status] ?? ['color' => 'gray', 'border' => 'border-gray-300'];
                                    $initials = collect(explode(' ', $lead->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                @endphp
                                <tr class="border-l-4 {{ $accent['border'] }}">
                                    <td class="px-3 py-3 text-sm align-top">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-gold-400 text-xs font-bold">{{ $initials }}</span>
                                            <span class="font-semibold text-gray-800">{{ $lead->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $lead->phone }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $lead->course_interested ?: '—' }}</td>
                                    <td class="px-3 py-3 text-sm align-top text-gray-600">{{ $lead->source ?: '—' }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$accent['color']">{{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <div class="relative inline-block text-left" x-data="{ open: false }">
                                            <button type="button" @click="open = !open" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gold-100 hover:text-gold-600 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c.621 0 1.125-.504 1.125-1.125S12.621 4.5 12 4.5s-1.125.504-1.125 1.125S11.379 6.75 12 6.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 10.5 12 10.5s-1.125.504-1.125 1.125S11.379 12.75 12 12.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 16.5 12 16.5s-1.125.504-1.125 1.125S11.379 18.75 12 18.75Z" /></svg>
                                            </button>
                                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-10">
                                                <a href="{{ route('leads.edit', $lead) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Edit') }}</a>
                                                <form method="post" action="{{ route('leads.destroy', $lead) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this inquiry?') }}');">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Delete') }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No inquiries logged yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $leads->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
