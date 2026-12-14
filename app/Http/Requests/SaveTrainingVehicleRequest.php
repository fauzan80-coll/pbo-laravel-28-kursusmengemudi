<?php

namespace App\Http\Requests;

use App\Models\TrainingVehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTrainingVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vehicle = $this->route('training_vehicle');

        return [
            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('training_vehicles', 'plate_number')->ignore($vehicle),
            ],
            'unit_name' => ['required', 'string', 'max:255'],
            'make_and_model' => ['required', 'string', 'max:255'],
            'transmission_type' => [
                'required',
                Rule::in(['manual', 'automatic']),
            ],
            'year' => ['required', 'integer', 'min:1990', 'max:'.(now()->year + 1)],
            'status' => [
                'required',
                Rule::in([
                    TrainingVehicle::STATUS_AVAILABLE,
                    TrainingVehicle::STATUS_MAINTENANCE,
                    TrainingVehicle::STATUS_UNAVAILABLE,
                ]),
            ],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'additional_hourly_charge' => ['required', 'numeric', 'min:0'],
        ];
    }
}
