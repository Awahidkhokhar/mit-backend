<?php

namespace App\Http\Requests\BatchSubject;

use Illuminate\Foundation\Http\FormRequest;

class CreateBatchSubject extends FormRequest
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
            'batch_id' => ['required', 'integer', 'exists:batches,id'],

            'rows' => ['required', 'array', 'min:1'],

            'rows.*.subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'rows.*.part' => ['required', 'in:I,II,III,IV'],
            'rows.*.semester' => ['required', 'in:I,II'],
        ];
    }
}
