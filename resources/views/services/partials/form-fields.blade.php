@php
    $tagIconPath = ['M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.169.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z', 'M6 6h.008v.008H6V6Z'];
    $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
    $infoIconPath = 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z';
@endphp

<div>
    <x-input-label for="name" :value="__('Service Name')" />
    <div class="relative mt-1">
        <span class="pointer-events-none absolute left-0 top-0 flex h-full w-11 items-center justify-center rounded-l-lg bg-gold-50 text-gold-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                @foreach ($tagIconPath as $path)
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                @endforeach
            </svg>
        </span>
        <x-text-input id="name" name="name" type="text" class="block w-full pl-14" placeholder="{{ __('Enter service name') }}" :value="old('name', $service->name ?? '')" required autofocus />
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div>
    <x-input-label for="price" :value="__('Price (₦)')" />
    <div class="relative mt-1">
        <span class="pointer-events-none absolute left-0 top-0 flex h-full w-11 items-center justify-center rounded-l-lg bg-gold-50 text-gold-500 font-bold">
            ₦
        </span>
        <x-text-input id="price" name="price" type="number" step="0.01" min="0.01" class="block w-full pl-14" placeholder="{{ __('Enter price') }}" :value="old('price', $service->price ?? '')" required />
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('price')" />
</div>

<div>
    <x-input-label for="external_cost" :value="__('Pass-Through Cost (₦) (optional)')" />
    <div class="relative mt-1">
        <span class="pointer-events-none absolute left-0 top-0 flex h-full w-11 items-center justify-center rounded-l-lg bg-gold-50 text-gold-500 font-bold">
            ₦
        </span>
        <x-text-input id="external_cost" name="external_cost" type="number" step="0.01" min="0" class="block w-full pl-14" placeholder="{{ __('e.g. a government processing fee bundled into the price') }}" :value="old('external_cost', $service->external_cost ?? '')" />
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('external_cost')" />
    <p class="mt-1 text-sm text-gray-500">{{ __('The part of the price that isn\'t your own income - e.g. a government fee you collect and pass on. Your reports will only count the rest as income. Leave blank if the whole price is yours.') }}</p>
    <p class="mt-2 text-sm font-semibold text-gray-700" x-data="{
            price: {{ old('price', $service->price ?? 0) }},
            externalCost: {{ old('external_cost', $service->external_cost ?? 0) }},
        }"
        x-init="
            $el.closest('form').querySelector('#price').addEventListener('input', (e) => price = parseFloat(e.target.value) || 0);
            $el.closest('form').querySelector('#external_cost').addEventListener('input', (e) => externalCost = parseFloat(e.target.value) || 0);
        "
    >
        {{ __('Your income per charge:') }}
        <span x-text="'₦' + Math.max(0, price - externalCost).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
    </p>
</div>

<div>
    <x-input-label for="category" :value="__('Walk-In Registration Category (optional)')" />
    <x-select id="category" name="category" class="mt-1 block w-full">
        <option value="">{{ __("Not used for walk-in registration") }}</option>
        @foreach (\App\Models\ServiceApplication::CATEGORIES as $value => $label)
            <option value="{{ $value }}" @selected(old('category', $service->category ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </x-select>
    <x-input-error class="mt-2" :messages="$errors->get('category')" />
    <p class="mt-1 text-sm text-gray-500">{{ __('Pick this if people also pay for this exact service from the Service Management "Register" screen (e.g. a different rate for walk-ins). If a category already has a service with this name, both will show up there as rate options.') }}</p>
</div>

<div>
    <x-input-label for="processing_days" :value="__('Processing Days (optional)')" />
    <div class="relative mt-1">
        <span class="pointer-events-none absolute left-0 top-0 flex h-full w-11 items-center justify-center rounded-l-lg bg-gold-50 text-gold-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $calendarIconPath }}" /></svg>
        </span>
        <x-text-input id="processing_days" name="processing_days" type="number" step="1" min="1" class="block w-full pl-14" placeholder="{{ __('Enter processing days (e.g. 30)') }}" :value="old('processing_days', $service->processing_days ?? '')" />
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('processing_days')" />

    <div class="mt-3 flex items-start gap-3 rounded-lg bg-blue-50 ring-1 ring-blue-100 p-4">
        <svg class="h-5 w-5 shrink-0 text-blue-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $infoIconPath }}" /></svg>
        <p class="text-sm text-blue-800">{{ __('If this service has a typical turnaround (e.g. 30 days for a Driver\'s License), staff marking it "Processing" will show its progress on the dashboard. Leave blank if there\'s nothing meaningful to track.') }}</p>
    </div>
</div>

<div>
    <div class="flex items-center gap-2.5">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="h-5 w-5 rounded border-gray-300 text-gold-600 shadow-sm focus:ring-gold-500">
        <label for="is_active" class="text-sm font-medium text-gray-800">{{ __('Active (billable to students)') }}</label>
    </div>
    <p class="mt-1 ml-[1.9rem] text-sm text-gray-500">{{ __('Active services will be available to add on student payments.') }}</p>
    <x-input-error class="mt-2" :messages="$errors->get('is_active')" />
</div>
