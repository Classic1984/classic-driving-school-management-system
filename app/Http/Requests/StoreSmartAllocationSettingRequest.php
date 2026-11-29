<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSmartAllocationSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'operating_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'savings_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'projects_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'personal_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            // Never before today - a setting is only ever allowed to
            // change future allocation, never reach back and change how
            // an already-recorded payment was split (see
            // SmartAllocationSetting::effectiveOn()).
            'effective_from' => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $total = (float) $this->input('operating_percentage')
                + (float) $this->input('savings_percentage')
                + (float) $this->input('projects_percentage')
                + (float) $this->input('personal_percentage');

            if (abs($total - 100) > 0.01) {
                $validator->errors()->add('operating_percentage', "The four percentages must add up to 100% (currently {$total}%).");
            }
        });
    }
}
