<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $this->isMethod('post')
            ? $this->user()?->can('create', Post::class)
            : $this->user()?->can('update', $post instanceof Post ? $post : Post::class);
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'type' => ['required', Rule::in([Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT])],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($post instanceof Post ? $post->id : null)],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date', 'required_if:status,'.Post::STATUS_PUBLISHED],
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}
