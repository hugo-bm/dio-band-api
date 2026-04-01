<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSongRequest extends FormRequest
{
    
    protected $stopOnFirstFailure = true;
    
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

 protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim($this->title),
            'album' => $this->album ? trim($this->album) : null,
            'gender' => ucfirst(strtolower(trim($this->gender))),
            'band_name' => trim($this->band_name),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'album' => ['nullable', 'string', 'max:60'],
            'gender' => ['required', 'string', 'max:50'],
            'track_number' => ['required', 'integer', 'min:1'],
            'release_date' => ['required', 'date', 'before_or_equal:today'],
            'duration' => ['required', 'integer', 'min:1'],
            'lyrics' => ['nullable', 'url'],

            
            'band_name' => ['required', 'string', 'exists:bands,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'band_name.exists' => 'The specified band does not exist.',
            'lyrics.url' => 'Lyrics must be a valid URL.',
            'release_date.before_or_equal' => 'Release date cannot be in the future.',
        ];
    }
}
