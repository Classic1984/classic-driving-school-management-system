@php($legend = $legend ?? __('Course Enrollment & Initial Payment'))

<fieldset class="rounded-xl ring-1 ring-line bg-paper/40 p-4">
    <legend class="inline-flex items-center gap-2 rounded-full bg-navy px-4 py-2 text-xs font-bold uppercase tracking-widest text-white">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.25c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
        <span x-show="registrationType === 'course'">{{ $legend }}</span>
        <span x-show="registrationType === 'service'">{{ __('Services & Initial Payment') }}</span>
    </legend>

    <div class="space-y-6 mt-2">
        <div x-show="registrationType === 'course'">
            <x-input-label for="course_id" :value="__('Course')" />
            <x-select id="course_id" name="course_id" class="mt-1 block w-full">
                <option value="">{{ __('Select a course') }}</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id') === (string) $course->id)>{{ $course->name }} — {{ $course->isWeekend() ? 'Weekend' : 'Weekday' }} (₦{{ number_format($course->fee, 2) }})</option>
                @endforeach
            </x-select>
            <x-input-error class="mt-2" :messages="$errors->get('course_id')" />
        </div>

        @isset($additionalOffers)
            @if ($additionalOffers->isNotEmpty())
                <div>
                    <x-input-label :value="__('Additional Offers')" />
                    <div class="mt-2 space-y-2">
                        @foreach ($additionalOffers as $offer)
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input
                                    type="checkbox"
                                    name="service_ids[]"
                                    value="{{ $offer->id }}"
                                    class="offer-checkbox rounded border-gray-300 text-gold-600 shadow-sm focus:ring-gold-500"
                                    data-service-id="{{ $offer->id }}"
                                    @checked(collect(old('service_ids', []))->contains((string) $offer->id))
                                >
                                {{ $offer->name }} (₦{{ number_format($offer->price, 2) }})
                            </label>
                        @endforeach
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('service_ids')" />
                </div>
            @endif
        @endisset

        <div x-show="registrationType === 'course'">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" id="starts_double_period" name="starts_double_period" value="1" @checked(old('starts_double_period')) class="rounded border-gray-300 text-gold-600 shadow-sm focus:ring-gold-500">
                {{ __('Starting Double Period training immediately (weekday courses only)') }}
            </label>
            <p class="mt-1 text-xs text-gray-500">{{ __('Double Period covers 4 training days in 2 calendar days, so the balance due date is shortened to 2 days instead of the course\'s usual grace period.') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('starts_double_period')" />
        </div>

        <div x-show="registrationType === 'course'">
            <x-input-label for="discount_choice" :value="__('Discount')" />
            <x-select id="discount_choice" name="discount_choice" class="mt-1 block w-full">
                <option value="">{{ __('No Discount') }}</option>
                @foreach (config('discounts.standard_presets') as $preset)
                    <option value="{{ $preset }}" @selected(old('discount_choice') === (string) $preset)>₦{{ number_format($preset) }}</option>
                @endforeach
                @if (auth()->user()->isDirector())
                    @foreach (config('discounts.director_presets') as $preset)
                        <option value="{{ $preset }}" @selected(old('discount_choice') === (string) $preset)>₦{{ number_format($preset) }}</option>
                    @endforeach
                    <option value="custom" @selected(old('discount_choice') === 'custom')>{{ __('Custom (Director Only)') }}</option>
                @endif
            </x-select>
            <x-input-error class="mt-2" :messages="$errors->get('discount_choice')" />
            @unless (auth()->user()->isDirector())
                <p class="mt-1 text-xs text-gold-600">{{ __('A Director must approve this discount before it applies - the student is enrolled at the full fee until then.') }}</p>
            @endunless
        </div>

        @if (auth()->user()->isDirector())
            <div id="custom-discount-fields" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="registrationType === 'course'">
                <div>
                    <x-input-label for="custom_discount_percentage" :value="__('Custom Percentage (%)')" />
                    <x-text-input id="custom_discount_percentage" name="custom_discount_percentage" type="number" step="0.01" min="0.01" max="100" class="mt-1 block w-full" :value="old('custom_discount_percentage')" />
                    <x-input-error class="mt-2" :messages="$errors->get('custom_discount_percentage')" />
                </div>
                <div>
                    <x-input-label for="custom_discount_amount" :value="__('OR Fixed Amount (₦)')" />
                    <x-text-input id="custom_discount_amount" name="custom_discount_amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('custom_discount_amount')" />
                    <x-input-error class="mt-2" :messages="$errors->get('custom_discount_amount')" />
                </div>
                <p class="sm:col-span-2 text-xs text-gray-500">{{ __('Enter either a percentage or a fixed amount, not both.') }}</p>
            </div>
        @endif

        <div id="discount-reason-wrapper" class="hidden space-y-6" x-show="registrationType === 'course'">
            <div>
                <x-input-label for="discount_reason" :value="__('Reason for Discount')" />
                <x-select id="discount_reason" name="discount_reason" class="mt-1 block w-full">
                    <option value="">{{ __('Select') }}</option>
                    @foreach (config('discounts.reasons') as $value => $label)
                        <option value="{{ $value }}" @selected(old('discount_reason') === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('discount_reason')" />
            </div>

            <div id="discount-reason-note-wrapper" class="hidden">
                <x-input-label for="discount_reason_note" :value="__('Please Specify')" />
                <x-text-input id="discount_reason_note" name="discount_reason_note" type="text" class="mt-1 block w-full" :value="old('discount_reason_note')" />
                <x-input-error class="mt-2" :messages="$errors->get('discount_reason_note')" />
            </div>
        </div>

        <div id="fee-preview" class="bg-white ring-1 ring-line rounded-xl p-4 text-sm space-y-1">
            <div class="flex justify-between" x-show="registrationType === 'course'"><span>{{ __('Package Fee') }}</span><span id="preview-package-fee">₦0.00</span></div>
            <div class="flex justify-between" x-show="registrationType === 'course'"><span>{{ __('Discount') }}</span><span id="preview-discount">₦0.00</span></div>
            <div class="flex justify-between font-semibold border-t border-line pt-1 mt-1" x-show="registrationType === 'course'"><span>{{ __('Final Course Fee') }}</span><span id="preview-final-fee">₦0.00</span></div>
            <div id="preview-offers-wrapper" class="hidden">
                <div class="flex justify-between"><span>{{ __('Additional Offers') }}</span><span id="preview-offers-total">₦0.00</span></div>
                <div class="flex justify-between font-semibold border-t border-line pt-1 mt-1"><span>{{ __('Total Package') }}</span><span id="preview-total-package">₦0.00</span></div>
            </div>
        </div>

        <div id="simple-payment-fields" x-show="registrationType === 'course'">
            <div>
                <x-input-label for="amount_paid" :value="__('Amount Paid Now')" />
                <x-text-input id="amount_paid" name="amount_paid" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount_paid')" />
                <p class="mt-1 text-xs text-gray-500">{{ __('Leave blank if no payment is being made yet.') }}</p>
                <x-input-error class="mt-2" :messages="$errors->get('amount_paid')" />
            </div>
        </div>

        @isset($additionalOffers)
            @if ($additionalOffers->isNotEmpty())
                <div id="allocation-payment-fields" class="hidden space-y-4">
                    <div>
                        <x-input-label for="total_amount_paid_now" :value="__('Amount Paid Now (Total)')" />
                        <x-text-input id="total_amount_paid_now" type="number" step="0.01" min="0" class="mt-1 block w-full" />
                        <p class="mt-1 text-xs text-gray-500">{{ __("Optional - type one combined amount and it fills Training first, then each ticked item below in order, until it runs out. Adjust the boxes below by hand afterward if you'd rather split it differently.") }}</p>
                    </div>

                    <div>
                        <x-input-label :value="__('Amount to Pay Now')" />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Optional, per item. Leave any row blank to keep that charge outstanding for now.') }}</p>
                    </div>

                    <div class="overflow-x-auto rounded-xl ring-1 ring-line">
                        <table class="min-w-full divide-y divide-line text-sm">
                            <thead>
                                <tr class="bg-navy-50 text-left text-xs font-semibold text-navy-700 uppercase tracking-wider">
                                    <th class="px-3 py-2">{{ __('Charge') }}</th>
                                    <th class="px-3 py-2">{{ __('Price') }}</th>
                                    <th class="px-3 py-2">{{ __('Amount to Pay') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line bg-white">
                                <tr x-show="registrationType === 'course'">
                                    <td class="px-3 py-2">{{ __('Training') }}</td>
                                    <td class="px-3 py-2" id="allocation-training-price">₦0.00</td>
                                    <td class="px-3 py-2">
                                        <input type="number" id="training_amount_input" name="training_amount" step="0.01" min="0" class="block w-32 border-line focus:border-gold-500 focus:ring-gold-500 rounded-lg shadow-sm" value="{{ old('training_amount') }}">
                                        <x-input-error class="mt-1" :messages="$errors->get('training_amount')" />
                                    </td>
                                </tr>
                                @foreach ($additionalOffers as $offer)
                                    <tr class="allocation-offer-row hidden" data-service-id="{{ $offer->id }}">
                                        <td class="px-3 py-2">{{ $offer->name }}</td>
                                        <td class="px-3 py-2">₦{{ number_format($offer->price, 2) }}</td>
                                        <td class="px-3 py-2">
                                            <input type="number" name="service_amounts[{{ $offer->id }}]" step="0.01" min="0" max="{{ $offer->price }}" class="service-amount-input block w-32 border-line focus:border-gold-500 focus:ring-gold-500 rounded-lg shadow-sm" value="{{ old("service_amounts.{$offer->id}") }}">
                                            <x-input-error class="mt-1" :messages="$errors->get('service_amounts.'.$offer->id)" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white ring-1 ring-line rounded-xl p-4 text-sm space-y-1">
                        <div class="flex justify-between font-medium"><span>{{ __('Amount Paid') }}</span><span id="preview-amount-paid">₦0.00</span></div>
                        <div class="flex justify-between font-semibold border-t border-line pt-1 mt-1"><span>{{ __('Balance') }}</span><span id="preview-balance">₦0.00</span></div>
                    </div>
                </div>
            @endif
        @endisset

        <div>
            <x-input-label for="payment_method" :value="__('Payment Method')" />
            <x-select id="payment_method" name="payment_method" class="mt-1 block w-full">
                <option value="">{{ __('Select') }}</option>
                @foreach (['cash' => 'Cash', 'card' => 'Card', 'bank_transfer' => 'Bank Transfer', 'mobile_money' => 'Mobile Money'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ __($label) }}</option>
                @endforeach
            </x-select>
            <x-input-error class="mt-2" :messages="$errors->get('payment_method')" />
        </div>

        <div id="payment-reassurance" class="hidden items-start gap-2 text-sm font-medium text-green-800 bg-green-50 ring-1 ring-green-200 rounded-xl px-3 py-2.5">
            <svg class="h-5 w-5 shrink-0 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
            <span>{{ __("This payment is recorded the moment you save below - there's no separate step in Payments.") }}</span>
        </div>

        <script>
            (function () {
                var courseFees = @json($courses->pluck('fee', 'id'));
                var offerPrices = @json(($additionalOffers ?? collect())->pluck('price', 'id'));
                var courseSelect = document.getElementById('course_id');
                var discountSelect = document.getElementById('discount_choice');
                var customPercentageInput = document.getElementById('custom_discount_percentage');
                var customAmountInput = document.getElementById('custom_discount_amount');
                var customFieldsWrapper = document.getElementById('custom-discount-fields');
                var reasonWrapper = document.getElementById('discount-reason-wrapper');
                var reasonSelect = document.getElementById('discount_reason');
                var reasonNoteWrapper = document.getElementById('discount-reason-note-wrapper');
                var previewPackageFee = document.getElementById('preview-package-fee');
                var previewDiscount = document.getElementById('preview-discount');
                var previewFinalFee = document.getElementById('preview-final-fee');
                var previewOffersWrapper = document.getElementById('preview-offers-wrapper');
                var previewOffersTotal = document.getElementById('preview-offers-total');
                var previewTotalPackage = document.getElementById('preview-total-package');
                var offerCheckboxes = document.querySelectorAll('.offer-checkbox');
                var simplePaymentFields = document.getElementById('simple-payment-fields');
                var allocationPaymentFields = document.getElementById('allocation-payment-fields');
                var trainingAmountInput = document.getElementById('training_amount_input');
                var allocationTrainingPrice = document.getElementById('allocation-training-price');
                var previewAmountPaid = document.getElementById('preview-amount-paid');
                var previewBalance = document.getElementById('preview-balance');
                var amountPaidInput = document.getElementById('amount_paid');
                var paymentReassurance = document.getElementById('payment-reassurance');
                var totalAmountPaidNowInput = document.getElementById('total_amount_paid_now');

                // The submit button lives further down the form, after this
                // partial - looked up lazily (rather than cached here) since
                // this script runs as the parser reaches it, before later
                // elements in the document exist yet.
                var cachedSubmitButton = null;
                var defaultSubmitLabel = null;

                function submitButton() {
                    if (! cachedSubmitButton) {
                        cachedSubmitButton = document.getElementById('registration-submit-button');
                        if (cachedSubmitButton) {
                            defaultSubmitLabel = cachedSubmitButton.dataset.defaultLabel || cachedSubmitButton.textContent.trim();
                        }
                    }

                    return cachedSubmitButton;
                }

                function formatNaira(amount) {
                    return '₦' + amount.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                function currentFee() {
                    return parseFloat(courseFees[courseSelect.value] || 0);
                }

                function tickedOfferIds() {
                    return Array.prototype.filter.call(offerCheckboxes, function (box) {
                        return box.checked;
                    }).map(function (box) {
                        return box.dataset.serviceId;
                    });
                }

                function offersTotal(ids) {
                    return ids.reduce(function (sum, id) {
                        return sum + (parseFloat(offerPrices[id]) || 0);
                    }, 0);
                }

                function recalculate() {
                    var fee = currentFee();
                    // Non-Director users don't get a discount_choice field at
                    // all (discounts are Director-only), so there's nothing to
                    // subtract for them.
                    var choice = discountSelect ? discountSelect.value : '';
                    var discountAmount = 0;

                    if (choice === 'custom') {
                        if (customFieldsWrapper) customFieldsWrapper.classList.remove('hidden');
                        var amount = parseFloat(customAmountInput ? customAmountInput.value : '') || 0;
                        var percentage = parseFloat(customPercentageInput ? customPercentageInput.value : '') || 0;
                        if (amount > 0) {
                            discountAmount = Math.min(amount, fee);
                        } else if (percentage > 0) {
                            discountAmount = fee * percentage / 100;
                        }
                    } else {
                        if (customFieldsWrapper) customFieldsWrapper.classList.add('hidden');
                        var presetAmount = parseFloat(choice) || 0;
                        discountAmount = Math.min(presetAmount, fee);
                    }

                    if (reasonWrapper) reasonWrapper.classList.toggle('hidden', ! choice);

                    var finalFee = Math.max(0, fee - discountAmount);

                    previewPackageFee.textContent = formatNaira(fee);
                    previewDiscount.textContent = formatNaira(discountAmount);
                    previewFinalFee.textContent = formatNaira(finalFee);

                    var ids = tickedOfferIds();
                    var hasOffers = ids.length > 0;
                    var offersSum = offersTotal(ids);
                    var totalPackage = finalFee + offersSum;

                    if (previewOffersWrapper) {
                        previewOffersWrapper.classList.toggle('hidden', ! hasOffers);
                        previewOffersTotal.textContent = formatNaira(offersSum);
                        previewTotalPackage.textContent = formatNaira(totalPackage);
                    }

                    if (simplePaymentFields) simplePaymentFields.classList.toggle('hidden', hasOffers);
                    if (allocationPaymentFields) allocationPaymentFields.classList.toggle('hidden', ! hasOffers);
                    if (allocationTrainingPrice) allocationTrainingPrice.textContent = formatNaira(finalFee);
                    if (trainingAmountInput) trainingAmountInput.max = finalFee;

                    // Show/hide each offer's allocation row to match its
                    // checkbox, clearing any leftover amount for a row that
                    // just got unticked so it doesn't submit silently.
                    Array.prototype.forEach.call(document.querySelectorAll('.allocation-offer-row'), function (row) {
                        var ticked = ids.indexOf(row.dataset.serviceId) !== -1;
                        row.classList.toggle('hidden', ! ticked);
                        if (! ticked) {
                            var input = row.querySelector('.service-amount-input');
                            if (input) input.value = '';
                        }
                    });

                    updateAmountPaidAndBalance(totalPackage, hasOffers);
                }

                function updateAmountPaidAndBalance(totalPackage, hasOffers) {
                    var amountPaid = 0;

                    if (hasOffers) {
                        amountPaid += parseFloat(trainingAmountInput ? trainingAmountInput.value : 0) || 0;
                        Array.prototype.forEach.call(document.querySelectorAll('.allocation-offer-row:not(.hidden) .service-amount-input'), function (input) {
                            amountPaid += parseFloat(input.value) || 0;
                        });
                    } else if (amountPaidInput) {
                        amountPaid += parseFloat(amountPaidInput.value) || 0;
                    }

                    if (previewAmountPaid && previewBalance) {
                        previewAmountPaid.textContent = formatNaira(amountPaid);
                        previewBalance.textContent = formatNaira(Math.max(0, totalPackage - amountPaid));
                    }

                    if (paymentReassurance) {
                        paymentReassurance.classList.toggle('hidden', amountPaid <= 0);
                        paymentReassurance.classList.toggle('flex', amountPaid > 0);
                    }

                    var button = submitButton();
                    if (button) {
                        var label = button.querySelector('[data-submit-label]') || button;
                        label.textContent = amountPaid > 0
                            ? defaultSubmitLabel + ' {!! __('& Record Payment') !!}'
                            : defaultSubmitLabel;
                    }
                }

                // Spreads one combined "Amount Paid Now (Total)" figure
                // across the per-item boxes below it: Training first (if
                // this is a course registration), then each ticked
                // Additional Offer in the order they're listed, filling
                // each up to its own price before moving to the next.
                // Anything left over once every ticked charge is fully
                // paid is simply not applied anywhere - this is a
                // convenience for the common "they paid X toward
                // everything" case, not a substitute for the per-item
                // boxes, which staff can still edit by hand afterward.
                function distributeTotal() {
                    if (! totalAmountPaidNowInput) return;

                    var remaining = parseFloat(totalAmountPaidNowInput.value) || 0;

                    if (trainingAmountInput && trainingAmountInput.offsetParent !== null) {
                        var trainingCap = parseFloat(trainingAmountInput.max) || 0;
                        var trainingFill = Math.min(remaining, trainingCap);
                        trainingAmountInput.value = trainingFill > 0 ? trainingFill : '';
                        remaining -= trainingFill;
                    }

                    Array.prototype.forEach.call(document.querySelectorAll('.allocation-offer-row:not(.hidden) .service-amount-input'), function (input) {
                        var cap = parseFloat(input.max) || 0;
                        var fill = Math.min(remaining, cap);
                        input.value = fill > 0 ? fill : '';
                        remaining -= fill;
                    });

                    recalculate();
                }

                // Keeps a per-charge "Amount to Pay" box from ever holding
                // more than that charge's own price - the server already
                // rejects an over-the-price amount on submit (see
                // StoreStudentRequest), but typing past the input's `max`
                // isn't blocked by the browser on its own, so without this
                // the live preview above could show a payment total/
                // balance that's impossible to actually save.
                function clampToMax(input) {
                    var max = parseFloat(input.max);
                    var value = parseFloat(input.value);

                    if (! isNaN(max) && ! isNaN(value) && value > max) {
                        input.value = max;
                    }
                }

                function toggleReasonNote() {
                    if (reasonNoteWrapper) reasonNoteWrapper.classList.toggle('hidden', reasonSelect.value !== 'other');
                }

                courseSelect.addEventListener('change', recalculate);
                if (discountSelect) discountSelect.addEventListener('change', recalculate);
                if (customPercentageInput) customPercentageInput.addEventListener('input', recalculate);
                if (customAmountInput) customAmountInput.addEventListener('input', recalculate);
                if (reasonSelect) reasonSelect.addEventListener('change', toggleReasonNote);
                Array.prototype.forEach.call(offerCheckboxes, function (box) {
                    box.addEventListener('change', recalculate);
                });
                if (trainingAmountInput) trainingAmountInput.addEventListener('input', function () {
                    clampToMax(trainingAmountInput);
                    recalculate();
                });
                if (amountPaidInput) amountPaidInput.addEventListener('input', recalculate);
                if (totalAmountPaidNowInput) totalAmountPaidNowInput.addEventListener('input', distributeTotal);
                Array.prototype.forEach.call(document.querySelectorAll('.service-amount-input'), function (input) {
                    input.addEventListener('input', function () {
                        clampToMax(input);
                        recalculate();
                    });
                });

                recalculate();
                toggleReasonNote();
            })();
        </script>
    </div>
</fieldset>
