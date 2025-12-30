<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudent extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photos' => 'nullable|image|mimes:jpg,jpeg,png,|max:2048',
            'photo_thumb' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',

            'cnic' => [
                'required',
                'regex:/^[0-9]{5}-[0-9]{7}-[0-9]$/',
                'unique:students,cnic',
            ],

            'roll_no' => 'required|string|max:50|unique:students,roll_no',

            'mobile' => [
                'required',
                'regex:/^03[0-9]{9}$/',
                'unique:students,mobile',
            ],
            'parent_mobile' => [
                'required',
                'regex:/^03[0-9]{9}$/',
                'unique:students,parent_mobile',
            ],

            'email' => 'required|email|unique:students,email',

            'date_of_birth' => 'required|date',
            'admission_date' => 'required|date',

            'admission_fees' => 'required|numeric|min:0',
            'semester_fees' => 'nullable|numeric|min:0',

            'admission_fees_reason' => 'required|string|min:3',
            'semester_fees_reason' => 'required|string|min:3',

            'program_id' => 'required|exists:programs,id',
            'batch_id' => 'required|exists:batches,id',
        ];
    }
}
