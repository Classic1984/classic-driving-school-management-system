<?php

namespace App\Http\Requests;

use App\Models\Expense;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request. A
     * Director may edit anything; an Accountant only their own draft -
     * see Expense::isEditableBy().
     */
    public function authorize(): bool
    {
        /** @var Expense $expense */
        $expense = $this->route('expense');

        return $expense->isEditableBy($this->user());
    }

    /**
     * Whether this submission is an Accountant saving an incomplete draft
     * to finish later, rather than actually submitting it.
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
        ];
    }
}
