<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        $productId = $this->route('product');

        return match ($action) {

            // CREATE PRODUCT
            'store' => [
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:products,slug',
                'sku' => 'nullable|string|max:64|unique:products,sku',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0',
                'is_active' => 'required|boolean',
            ],

            // UPDATE PRODUCT
            'update' => [
                'category_id' => 'sometimes|required|exists:categories,id',
                'name' => 'sometimes|required|string|max:255',

                'slug' => [
                    'sometimes',
                    'nullable',
                    'string',
                    'max:255',
                    Rule::unique('products', 'slug')->ignore($productId),
                ],

                'sku' => [
                    'sometimes',
                    'nullable',
                    'string',
                    'max:64',
                    Rule::unique('products', 'sku')->ignore($productId),
                ],

                'description' => 'sometimes|nullable|string',
                'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'price' => 'sometimes|required|numeric|min:0',
                'stock_quantity' => 'sometimes|required|integer|min:0',
                'is_active' => 'sometimes|required|boolean',
            ],

            default => [],
        };
    }
}
