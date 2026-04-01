<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:60',
                'unique:bands,name'
            ],
            'gender' => [
                'required',
                'string',
                'max:50'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Band already exists.',
            'name.required' => 'Band name is required.',
        ];
    }
}
