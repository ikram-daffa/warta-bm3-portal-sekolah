<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Post|null $post */
        $post = $this->route('post');

        return $post !== null && ($this->user()?->can('review', $post) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['publish', 'request_revision', 'unpublish'])],
            'note' => [
                Rule::when(
                    $this->input('decision') === 'request_revision',
                    ['required', 'string', 'min:10', 'max:600'],
                    ['nullable', 'string', 'max:600'],
                ),
            ],
            'is_featured' => ['nullable', 'boolean'],
            'is_pinned' => ['nullable', 'boolean'],
            'is_urgent' => ['nullable', 'boolean'],
        ];
    }
}
