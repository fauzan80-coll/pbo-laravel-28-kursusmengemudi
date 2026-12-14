<?php

namespace App\Http\Requests;

use App\Models\SimulationExam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSimulationExamResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => [
                'required',
                Rule::in([SimulationExam::STATUS_PASSED, SimulationExam::STATUS_FAILED]),
            ],
            'evaluator_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
