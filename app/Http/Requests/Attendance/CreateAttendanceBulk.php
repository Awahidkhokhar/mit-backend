<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class CreateAttendanceBulk extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            '*.student_id' => 'required|exists:students,id',
            '*.batch_id' => 'required|exists:batches,id',
            '*.subject_id' => 'required|exists:subjects,id',
            '*.status' => 'required|in:P,A,L',
            '*.attendance_date' => 'required|date',
            '*.start_time' => 'required',
            '*.end_time' => 'required',
            '*.lecture_type' => 'required|in:theory,lab',
            '*.duration' => 'required|integer|min:1',
        ];
    }
}
