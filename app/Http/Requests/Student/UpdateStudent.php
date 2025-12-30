<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudent extends FormRequest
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
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'cnic' => 'required|string|max:15',
            'roll_no' => 'required|string|max:50',
            'mobile' => 'required|string|max:15',
            'parent_mobile' => 'required|string|max:15',
            'email' => 'nullable|email|max:255',
            'date_of_birth' => 'required|date',
            'admission_date' => 'required|date',
            'admission_fees' => 'required|numeric',
            'semester_fees' => 'required|numeric',
            'admission_fees_reason' => 'nullable|string',
            'semester_fees_reason' => 'nullable|string',
            'program_id' => 'required|exists:programs,id',
            'batch_id' => 'required|exists:batches,id',
            'photos' => 'nullable|image|max:4096',
        ];

    }
}
