<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class BlogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (!$this->filled('slug') && $this->filled('title')) {
            $this->merge([
                'slug' => Str::slug($this->title),
            ]);
        } elseif ($this->filled('slug')) {
            $this->merge([
                'slug' => Str::slug($this->slug),
            ]);
        }
    }

    public function rules()
    {
        $blog = $this->route('blog');
        $blogId = is_object($blog) ? $blog->id : $blog;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blogs', 'title')->ignore($blogId)->whereNull('deleted_at'),
            ],
            'slug' => [
                'required',
                'string',
                'max:191',
                Rule::unique('blogs', 'slug')->ignore($blogId)->whereNull('deleted_at'),
            ],
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg,webp|max:10240',
            'excerpt' => 'nullable|string',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Please enter blog title.',
            'title.unique' => 'A blog post with this title already exists. Please choose a unique title.',
            'slug.required' => 'Please enter or generate a URL slug.',
            'slug.unique' => 'This blog URL slug already exists. Please enter a unique slug.',
            'image.image' => 'The cover image must be a valid image file (JPG, PNG, WebP).',
        ];
    }
}


