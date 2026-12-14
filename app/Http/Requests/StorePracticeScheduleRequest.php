<?php

namespace App\Http\Requests;

use App\Domain\Scheduling\LessonSchedulerInterface;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use InvalidArgumentException;

class StorePracticeScheduleRequest extends FormRequest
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
            'schedule_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->has('start_time') || $validator->errors()->has('end_time')) {
                return;
            }

            try {
                app(LessonSchedulerInterface::class)->calculateDurationHours(
                    (string) $this->input('start_time'),
                    (string) $this->input('end_time'),
                );
            } catch (InvalidArgumentException $exception) {
                $validator->errors()->add('end_time', $exception->getMessage());
            }
        });
    }
}
