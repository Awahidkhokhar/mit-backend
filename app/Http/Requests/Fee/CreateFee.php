<?php

namespace App\Http\Requests\Fee;

use Illuminate\Foundation\Http\FormRequest;

class CreateFee extends FormRequest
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
            'student_id' => ['required', 'integer', 'exists:students,id'],

            'fees' => ['required', 'array', 'min:1'],

            'fees.*.receipt_no' => [
                'required',
                'string',
                'max:255',
                'distinct',
                'unique:fees,receipt_no',
            ],

            'fees.*.fees' => [
                'required',
                'integer',
                'min:0',
            ],

            'fees.*.fees_type' => [
                'required',
                'string',
                'max:255',
            ],

            'fees.*.part' => [
                'required',
                'string',
                'max:255',
            ],

            'fees.*.semester' => [
                'required',
                'string',
                'max:255',
            ],

            'fees.*.date' => [
                'required',
                'date',
            ],
        ];
    }
}
