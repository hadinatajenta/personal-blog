<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $postRouteParam = $this->route('post');
        $postId = is_object($postRouteParam) ? $postRouteParam->id : $postRouteParam;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/',
                Rule::unique('posts', 'slug')->ignore($postId),
            ],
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
            'meta.canonical_url' => ['nullable', 'url', 'max:255'],
            'meta.focus_keyword' => ['nullable', 'string', 'max:120'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'keyword_ids' => ['nullable', 'array'],
            'keyword_ids.*' => ['integer', 'exists:keywords,id'],
        ];
    }
}
