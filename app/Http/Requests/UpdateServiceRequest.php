<?php

namespace App\Http\Requests;

use App\Models\ServiceApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', Rule::unique('services', 'name')->ignore($this->route('service'))],
            'price' => ['required', 'numeric', 'min:0.01'],
            'external_cost' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'is_active' => ['boolean'],
            'processing_days' => ['nullable', 'integer', 'min:1'],
            'category' => ['nullable', 'in:'.implode(',', array_keys(ServiceApplication::CATEGORIES))],
        ];
    }
}
