<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Smart Finance - Allocation Settings') }}
        </h2>
    </x-slot>

    @php
        $cogIconPath = 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
    @endphp

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative overflow-hidden bg-gradient-to-r from-navy-900 via-navy-800 to-navy px-4 py-6 sm:px-8">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-500/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cogIconPath }}" /></svg>

                    <div class="relative flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $cogIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white">{{ __('Allocation Settings') }}</h3>
                            <p class="text-sm text-gray-400">{{ __('Changes only apply to payments received from the effective date onward - nothing already allocated changes.') }}</p>
                        </div>
                    </div>
                </div>

                <div
                    class="p-4 sm:p-8"
                    x-data="{
                        operating: {{ old('operating_percentage', $current?->operating_percentage ?? 50) }},
                        savings: {{ old('savings_percentage', $current?->savings_percentage ?? 25) }},
                        projects: {{ old('projects_percentage', $current?->projects_percentage ?? 15) }},
                        personal: {{ old('personal_percentage', $current?->personal_percentage ?? 10) }},
                        get total() {
                            return (Number(this.operating) || 0) + (Number(this.savings) || 0) + (Number(this.projects) || 0) + (Number(this.personal) || 0);
                        },
                        get isValid() {
                            return Math.abs(this.total - 100) < 0.01;
                        },
                    }"
                >
                    <form method="post" action="{{ route('smart-finance.settings.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="operating_percentage" :value="__('Business Operating %')" />
                                <x-text-input id="operating_percentage" name="operating_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" x-model="operating" required />
                                <x-input-error class="mt-2" :messages="$errors->get('operating_percentage')" />
                            </div>
                            <div>
                                <x-input-label for="savings_percentage" :value="__('Savings %')" />
                                <x-text-input id="savings_percentage" name="savings_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" x-model="savings" required />
                                <x-input-error class="mt-2" :messages="$errors->get('savings_percentage')" />
                            </div>
                            <div>
                                <x-input-label for="projects_percentage" :value="__('Projects %')" />
                                <x-text-input id="projects_percentage" name="projects_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" x-model="projects" required />
                                <x-input-error class="mt-2" :messages="$errors->get('projects_percentage')" />
                            </div>
                            <div>
                                <x-input-label for="personal_percentage" :value="__('Personal %')" />
                                <x-text-input id="personal_percentage" name="personal_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" x-model="personal" required />
                                <x-input-error class="mt-2" :messages="$errors->get('personal_percentage')" />
                            </div>
                        </div>

                        <p class="text-sm font-semibold" :class="isValid ? 'text-green-600' : 'text-red-600'">
                            <span x-text="'{{ __('Total') }}: ' + total.toFixed(2) + '%'"></span>
                            <span x-show="!isValid">— {{ __('must equal 100%') }}</span>
                        </p>

                        <div>
                            <x-input-label for="effective_from" :value="__('Effective From')" />
                            <x-text-input id="effective_from" name="effective_from" type="date" class="mt-1 block w-full sm:w-auto" :value="old('effective_from', now()->toDateString())" min="{{ now()->toDateString() }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('effective_from')" />
                        </div>

                        <div class="pt-4 border-t border-gray-200">
                            <button type="submit" :disabled="!isValid" :class="isValid ? 'bg-navy hover:bg-navy-700' : 'bg-gray-300 cursor-not-allowed'" class="inline-flex items-center gap-2 rounded-lg px-5 py-3 text-sm font-bold text-gold-400 transition">
                                {{ __('Save New Allocation') }}
                            </button>
                            <a href="{{ route('smart-finance.index') }}" class="ml-4 text-sm text-gray-600 hover:underline">{{ __('Back to Smart Finance') }}</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-6">
                <h4 class="text-sm font-bold text-gray-900 mb-4">{{ __('Allocation History') }}</h4>
                @if ($history->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No allocation percentages have ever been set.') }}</p>
                @else
                    <div class="overflow-x-auto rounded-xl ring-1 ring-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    <th class="px-4 py-3">{{ __('Effective From') }}</th>
                                    <th class="px-4 py-3">{{ __('Operating') }}</th>
                                    <th class="px-4 py-3">{{ __('Savings') }}</th>
                                    <th class="px-4 py-3">{{ __('Projects') }}</th>
                                    <th class="px-4 py-3">{{ __('Personal') }}</th>
                                    <th class="px-4 py-3">{{ __('Set By') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($history as $setting)
                                    <tr class="{{ $current?->id === $setting->id ? 'bg-gold-50/40' : '' }}">
                                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">
                                            {{ $setting->effective_from->format('M j, Y') }}
                                            @if ($current?->id === $setting->id)
                                                <span class="ml-1 text-xs font-semibold text-gold-700">({{ __('current') }})</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ rtrim(rtrim(number_format($setting->operating_percentage, 2), '0'), '.') }}%</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ rtrim(rtrim(number_format($setting->savings_percentage, 2), '0'), '.') }}%</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ rtrim(rtrim(number_format($setting->projects_percentage, 2), '0'), '.') }}%</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ rtrim(rtrim(number_format($setting->personal_percentage, 2), '0'), '.') }}%</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $setting->createdBy?->name ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
