<?php

namespace App\Http\Requests\Program;

use Illuminate\Foundation\Http\FormRequest;

class CreateProgram extends FormRequest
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
            'program' => $this->normalizeSpaces($this->program),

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
            'program' => 'required|string|unique:programs,program|max:255',
            'semester' => 'required|integer|min:1|max:20',
        ];
    }
}
