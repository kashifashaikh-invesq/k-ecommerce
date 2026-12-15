<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use RuntimeException;

class ProductService
{
    // STORE NEW PRODUCT
    public function store(array $data): Product
    {
        // Generate slug from product name
        $slug = Str::slug($data['name']);

        if (Product::where('slug', $slug)->exists()) {
            throw new RuntimeException('This product already exists.');
        }

        // Generate SKU if not provided
        if (empty($data['sku'])) {
            $prefix = strtoupper(substr($slug, 0, 3));
            $data['sku'] = $prefix . '-' . strtoupper(Str::random(6));
        }

        // Upload product image
        if (!empty($data['image'])) {
            $data['image'] = $data['image']->store('products', 'public');
        }

        return Product::create([
            'category_id'    => $data['category_id'],
            'name'           => $data['name'],
            'slug'           => $slug,
            'sku'            => $data['sku'],
            'description'    => $data['description'] ?? null,
            'image'          => $data['image'] ?? null,
            'price'          => $data['price'],
            'stock_quantity' => $data['stock_quantity'],
            'is_active'      => $data['is_active'] ?? true,
        ]);
    }

    // LIST ALL PRODUCTS
    public function index()
    {
        return Product::with('category')->latest()->get();
    }

    // SHOW PRODUCT BY ID
    public function show(int $id): Product
    {
        return Product::with('category')->findOrFail($id);
    }

    // PARTIAL UPDATE PRODUCT
    public function update(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);

        // Update slug if product name changes
        if (isset($data['name'])) {
            $slug = Str::slug($data['name']);

            if (Product::where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()) {
                throw new RuntimeException('This product already exists.');
            }

            $data['slug'] = $slug;
        }

        $oldImage = $product->image;

        // Upload new image
        if (!empty($data['image'])) {
            $data['image'] = $data['image']->store('products', 'public');
        }

        $product->update($data);

        // Delete old image after successful update
        if (!empty($data['image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return $product->refresh()->load('category');
    }

    // DELETE PRODUCT
    public function delete(int $id): bool
    {
        $product = Product::findOrFail($id);

        $image = $product->image;

        $deleted = (bool) $product->delete();

        // Delete product image
        if ($deleted && $image) {
            Storage::disk('public')->delete($image);
        }

        return $deleted;
    }
}
