<?php

namespace App\Http\Requests\Fee;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFee extends FormRequest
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
            // 'student_id' => 'required|integer',
            'receipt_no' => 'required|string',
            'fees' => 'required|integer|min:0',
            'fees_type' => 'required|string|max:255',
            'part' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'date' => 'required|date',
        ];
    }
}
