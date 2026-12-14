<?php

namespace App\Http\Requests;

use App\Models\Instructor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $instructor = $this->route('instructor');

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'license_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('instructors', 'license_number')->ignore($instructor),
            ],
            'certification' => ['nullable', 'string', 'max:255'],
            'transmission_specialization' => [
                'required',
                Rule::in([
                    Instructor::SPECIALIZATION_MANUAL,
                    Instructor::SPECIALIZATION_AUTOMATIC,
                    Instructor::SPECIALIZATION_BOTH,
                ]),
            ],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
