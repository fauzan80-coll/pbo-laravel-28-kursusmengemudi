<?php

namespace App\Http\Requests;

use App\Models\HourPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveHourPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $package = $this->route('hour_package');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('hour_packages', 'name')->ignore($package),
            ],
            'hours' => ['required', 'numeric', 'gt:0', 'max:9999'],
            'price' => ['required', 'numeric', 'min:0'],
            'transmission_supported' => [
                'required',
                Rule::in([
                    HourPackage::TRANSMISSION_MANUAL,
                    HourPackage::TRANSMISSION_AUTOMATIC,
                    HourPackage::TRANSMISSION_BOTH,
                ]),
            ],
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
