<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimulationExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'instructor_id' => ['required', 'integer', 'exists:instructors,id'],
            'training_vehicle_id' => ['required', 'integer', 'exists:training_vehicles,id'],
            'exam_at' => ['required', 'date_format:Y-m-d\TH:i', 'after_or_equal:now'],
            'duration_hours' => ['sometimes', 'numeric', 'min:0.5', 'max:4'],
            'evaluator_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
