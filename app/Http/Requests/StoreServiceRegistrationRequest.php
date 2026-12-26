<?php

namespace App\Http\Requests;

use App\Models\ServiceApplicant;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRegistrationRequest extends FormRequest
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
     * - "existing": an already-enrolled Student buying this service too -
     *   unchanged, still billed through StudentService.
     * - "existing_applicant": someone who already has a Service Applicant
     *   profile (e.g. from an earlier Learner's Permit application) is now
     *   applying for another service.
     * - "new_applicant": a brand new Service Applicant profile.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mode' => ['required', 'in:existing,existing_applicant,new_applicant'],
            'student_id' => ['required_if:mode,existing', 'nullable', 'exists:students,id'],
            'service_applicant_id' => ['required_if:mode,existing_applicant', 'nullable', 'exists:service_applicants,id'],
            'name' => ['required_if:mode,new_applicant', 'nullable', 'string', 'max:255'],
            'phone' => ['required_if:mode,new_applicant', 'nullable', 'string', 'max:20'],
            'alternative_phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:255'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,card,bank_transfer,mobile_money'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * Section 12 of the Service Applicants proposal: before creating a new
     * applicant, check whether one already exists by phone or email, and
     * offer to attach to that profile instead of silently creating a
     * duplicate. This never blocks the submission outright or merges
     * anything automatically - it just points staff at the existing
     * profile so they can switch tabs and pick it.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('mode') !== 'new_applicant' || ! $this->filled('phone')) {
                return;
            }

            $duplicate = ServiceApplicant::findDuplicate($this->input('phone'), $this->input('email'));

            if ($duplicate) {
                $validator->errors()->add(
                    'phone',
                    "A profile already exists for this phone number: {$duplicate->name}. Switch to the \"Existing Applicant\" tab and select them, or use a different phone number if this is genuinely a different person."
                );
            }
        });
    }
}
