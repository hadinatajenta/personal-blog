<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:512'],
            'content' => ['nullable', 'string'],
            'status' => ['sometimes', 'required', 'in:draft,scheduled,published,archived'],
            'is_featured' => ['boolean'],
            'read_time_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'scheduled_for' => ['nullable', 'date'],
            'hero_image_path' => ['nullable', 'string', 'max:255'],
            'meta' => ['nullable', 'array'],
            'meta.meta_title' => ['nullable', 'string', 'max:255'],
            'meta.meta_description' => ['nullable', 'string', 'max:255'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'keyword_ids' => ['nullable', 'array'],
            'keyword_ids.*' => ['integer', 'exists:keywords,id'],
        ];
    }
}
