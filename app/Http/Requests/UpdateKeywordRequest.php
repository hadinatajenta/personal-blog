<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKeywordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $keywordId = $this->route('keyword')?->id;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'slug' => [
                'nullable',
                'string',
                'max:160',
                Rule::unique('keywords', 'slug')->ignore($keywordId),
            ],
            'intent' => ['nullable', 'string', 'max:120'],
            'tone' => ['nullable', 'string', 'max:120'],
        ];
    }
}

