<?php

namespace App\Http\Requests\Subject;

use Illuminate\Foundation\Http\FormRequest;

class CreateSubject extends FormRequest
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
            'program_id' => ['required', 'exists:programs,id'],

            'rows' => ['required', 'array', 'min:1'],

            'rows.*.subject_title' => ['required', 'string', 'max:255'],
            'rows.*.credit_hour' => ['required', 'integer', 'min:1'],

        ];
    }
}
