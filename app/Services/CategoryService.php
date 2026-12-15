<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Str;
use RuntimeException;

class CategoryService
{
    public function store(array $data): Category
    {
        $slug = Str::slug($data['name']);

        if (Category::where('slug', $slug)->exists()) {
            throw new RuntimeException('this category already exist.');
        }

        return Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);
    }

    public function index()
    {
        return Category::latest()->get();
    }

    public function show(int $id): Category
    {
        return Category::findOrFail($id);
    }

    public function update(int $id, array $data): Category
    {
        $category = Category::findOrFail($id);

        $category->update($data);

        return $category->refresh();
    }

    public function delete(int $id): bool
    {
        $category = Category::findOrFail($id);

        return (bool) $category->delete();
        
    }
}
