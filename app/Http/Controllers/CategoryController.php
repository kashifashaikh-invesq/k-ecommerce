<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryService->store(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'category created successfully',
                'data' => $category
            ], 200);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Log::error('Category creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to create category.'
            ], 500);
        }
    }

    public function index()
    {
        try {
            $category = $this->categoryService->index();

            return response()->json([
                'status' => true,
                'message' => 'Categories fetched successfully.',
                'data' => $category,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('categories fetched failed:' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch categories.'
            ], 500);
        }
    }

    public function show(int $id)
    {
        try {
            $role = $this->categoryService->show($id);

            return response()->json([
                'status' => true,
                'message' => 'Category fetched successfully',
                'data' => $role
            ]);
        } catch (\Throwable $e) {
            Log::error('Category fetched failed:' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch Category'
            ], 500);
        }
    }

    public function update(CategoryRequest $request, int $id)
    {
        try {
            $category = $this->categoryService->update(
                $id,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Category updated successfully',
                'data' => $category
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found'
            ], 404);
        } catch (\Throwable $e) {
            Log::error('Category update failed' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'unable to update category'
            ], 500);
        }
    }

    public function delete(int $id): JsonResponse
    {
        try {
            $this->categoryService->delete($id);

            return response()->json([
                'status' => true,
                'message' => 'Category deleted successfully'
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found'
            ], 404);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);
        } catch (\Throwable $e) {
            Log::error('Category update failed' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'unable to update category'
            ], 500);
        }
    }
}
