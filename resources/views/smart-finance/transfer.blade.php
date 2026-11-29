<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transfer Between Accounts') }}
        </h2>
    </x-slot>

    @php
        $transferIconPath = 'M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5';
        $balances = \App\Services\SmartFinanceService::balances();
    @endphp

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="relative overflow-hidden bg-gradient-to-r from-navy-900 via-navy-800 to-navy px-4 py-6 sm:px-8">
                    <svg class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 text-gold-500/10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $transferIconPath }}" /></svg>

                    <div class="relative flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500/15 text-gold-400 ring-1 ring-gold-400/30">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $transferIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white">{{ __('Transfer Between Accounts') }}</h3>
                            <p class="text-sm text-gray-400">{{ __('An internal reassignment only - nothing moves between real bank accounts.') }}</p>
                        </div>
                    </div>
                </div>

                <form method="post" action="{{ route('smart-finance.transfer.store') }}" class="p-4 sm:p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="from_account" :value="__('From Account')" />
                            <x-select id="from_account" name="from_account" class="mt-1 block w-full" required>
                                <option value="">{{ __('Select an account') }}</option>
                                @foreach (\App\Models\Expense::ACCOUNTS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('from_account') === $value)>{{ __($label) }} (₦{{ number_format($balances[$value]['available'], 2) }} {{ __('available') }})</option>
                                @endforeach
                            </x-select>
                            <x-input-error class="mt-2" :messages="$errors->get('from_account')" />
                        </div>

                        <div>
                            <x-input-label for="to_account" :value="__('To Account')" />
                            <x-select id="to_account" name="to_account" class="mt-1 block w-full" required>
                                <option value="">{{ __('Select an account') }}</option>
                                @foreach (\App\Models\Expense::ACCOUNTS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('to_account') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error class="mt-2" :messages="$errors->get('to_account')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="amount" :value="__('Amount')" />
                        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>

                    <div>
                        <x-input-label for="reason" :value="__('Reason (optional)')" />
                        <x-textarea id="reason" name="reason" rows="2" class="mt-1 block w-full">{{ old('reason') }}</x-textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('reason')" />
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-navy hover:bg-navy-700 px-5 py-3 text-sm font-bold text-gold-400 transition">
                            {{ __('Record Transfer') }}
                        </button>
                        <a href="{{ route('smart-finance.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
