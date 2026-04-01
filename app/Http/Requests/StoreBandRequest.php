<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBandRequest extends FormRequest
{
     protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
            'gender' => ucfirst(strtolower(trim($this->gender))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60', 'unique:bands,name'],
            'gender' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Band name is required.',
            'name.unique' => 'This band already exists.',
            'gender.required' => 'Gender is required.',
        ];
    }
}
