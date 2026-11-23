<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ProductRequest extends FormRequest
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
        $product = $this->route('product');
        $productId = is_object($product) ? $product->id : $product;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'title')->ignore($productId)->whereNull('deleted_at'),
            ],
            'slug' => [
                'required',
                'string',
                'max:191',
                Rule::unique('products', 'slug')->ignore($productId)->whereNull('deleted_at'),
            ],
            'image' => 'nullable|image|mimes:png,jpeg,jpg,gif,svg,webp|max:10240',
            'category_id' => 'nullable|exists:categories,id',
            'finish_id' => 'nullable|exists:finishes,id',
            'wood_id' => 'nullable|exists:woods,id',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|image|mimes:png,jpeg,jpg,gif,svg,webp|max:10240',
            'length_cm' => 'nullable|numeric|min:0',
            'breadth_cm' => 'nullable|numeric|min:0',
            'height_cm' => 'nullable|numeric|min:0',
            'length_in' => 'nullable|numeric|min:0',
            'breadth_in' => 'nullable|numeric|min:0',
            'height_in' => 'nullable|numeric|min:0',
            'dimension' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Please enter product title.',
            'title.unique' => 'A product with this name already exists. Please choose a unique product name.',
            'slug.required' => 'Please enter or generate a product slug.',
            'slug.unique' => 'This product URL slug already exists. Please enter a unique slug.',
            'image.image' => 'The main product image must be a valid image file.',
            'gallery_images.*.image' => 'Each gallery photo must be a valid image file.',
        ];
    }
}


