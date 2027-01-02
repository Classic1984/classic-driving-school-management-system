<?php

namespace App\Http\Requests;

use App\Models\Expense;
use App\Models\ExpenseBudget;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Whether this submission is an Accountant saving an incomplete draft
     * to finish later, rather than actually submitting/recording it. A
     * Director's own entry is never a draft - it's always immediately
     * effective, same as before this concept existed.
     */
    public function isDraft(): bool
    {
        return $this->user()->isAccountant() && $this->input('action') === 'draft';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $draft = $this->isDraft();

        return [
            'action' => ['nullable', Rule::in(['draft', 'submit'])],
            'category' => ['required', Rule::in(array_keys(Expense::categoryLabels()))],
            'account' => ['nullable', Rule::in(array_keys(Expense::ACCOUNTS))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'vendor' => [$draft ? 'nullable' : 'required', 'string', 'max:255'],
            'payment_method' => [$draft ? 'nullable' : 'required', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'department' => [$draft ? 'nullable' : 'required', Rule::in(array_keys(Expense::DEPARTMENTS))],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'receipt_photo' => ['nullable', 'image', 'max:4096'],
            'budget_override_justification' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * A Director's own entry is immediately 'paid', with no later
     * approval step to catch an over-budget category - so it's checked
     * right here, requiring a written justification before it's allowed
     * through. An Accountant's submission is never blocked this way; the
     * same check instead gates the Director's approve() action later.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->user()->isDirector() || $this->isDraft()) {
                return;
            }

            $category = $this->input('category');
            $amount = (float) $this->input('amount');
            $date = $this->input('expense_date');

            if (! $category || ! $amount || ! $date) {
                return;
            }

            $expenseDate = Carbon::parse($date);

            if (
                ExpenseBudget::wouldExceed($category, $expenseDate->month, $expenseDate->year, $amount)
                && ! $this->filled('budget_override_justification')
            ) {
                $validator->errors()->add(
                    'budget_override_justification',
                    'This would exceed the budget for this category this month - provide a justification to override it.'
                );
            }
        });
    }
}
