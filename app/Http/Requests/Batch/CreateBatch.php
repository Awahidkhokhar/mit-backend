<?php

namespace App\Http\Requests\Batch;

use Illuminate\Foundation\Http\FormRequest;

class CreateBatch extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {

        $this->merge([
            'batch_name' => $this->normalizeSpaces($this->batch_name),
            'shift' => trim($this->input('shift')),
        ]);
    }

    private function normalizeSpaces(string $value)
    {
        return preg_replace('/\s+/', ' ', trim($value));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'program_id' => 'required|integer',
            'batch_name' => 'required|string',
            'batch_year' => 'required|integer|min:1900|max:2100',
            'shift' => 'required|string|max:255',
        ];
    }
}
