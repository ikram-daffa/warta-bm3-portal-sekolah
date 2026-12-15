<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Post|null $post */
        $post = $this->route('post');

        return $post !== null && ($this->user()?->can('update', $post) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'min:20', 'max:360'],
            'body' => ['required', 'string', 'min:40'],
            'target_audience' => ['nullable', Rule::in(['all', 'students', 'teachers', 'parents'])],
            'cover_preset' => ['nullable', 'string', 'max:255'],
            'cover_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_caption' => ['nullable', 'string', 'max:255'],
            'submit_action' => ['required', Rule::in(['draft', 'submit', 'publish'])],
            'is_featured' => ['nullable', 'boolean'],
            'is_pinned' => ['nullable', 'boolean'],
            'is_urgent' => ['nullable', 'boolean'],
        ];
    }
}
