<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
        $bookId = $this->route('id');
        
        return [
            'title' => 'sometimes|required|string|max:255|min:1',
            'author' => 'sometimes|required|string|max:255|min:1',
            'isbn' => 'nullable|string|max:255|unique:books,isbn,' . $bookId,
            'published_at' => 'nullable|date|before_or_equal:today',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.string' => 'The title must be a valid text.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'title.min' => 'The title must be at least 1 character.',
            
            'author.required' => 'The author field is required.',
            'author.string' => 'The author must be a valid text.',
            'author.max' => 'The author may not be greater than 255 characters.',
            'author.min' => 'The author must be at least 1 character.',
            
            'isbn.string' => 'The ISBN must be a valid text.',
            'isbn.max' => 'The ISBN may not be greater than 255 characters.',
            'isbn.unique' => 'This ISBN already exists. Please use a different ISBN.',
            
            'published_at.date' => 'The published date must be a valid date.',
            'published_at.before_or_equal' => 'The published date cannot be in the future.',
            
            'description.string' => 'The description must be a valid text.',
            'description.max' => 'The description may not be greater than 1000 characters.',
        ];
    }
}
