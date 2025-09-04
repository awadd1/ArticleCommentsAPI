<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content' => 'required|string|min:5|max:1000',
            'article_id' => 'required|exists:articles,id'
        ];
    }

    public function messages(): array
    {
        return [
            'article_id.required' => 'Article ID required',
            'article_id.exists' => 'The selected article does not exist',
            'content.required' => 'Comment content is required',
            'content.max' => 'The comment must not exceed 1000 characters!',
        ];
    }
}
