<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\ProductRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    // CREATE PRODUCT
    public function store(ProductRequest $request): JsonResponse
    {
        try {
            $product = $this->productService->store(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Product created successfully.',
                'data' => $product,
            ], 201);

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (Throwable $e) {
            Log::error('Product creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to create product.',
            ], 500);
        }
    }

    // GET ALL PRODUCTS
    public function index(): JsonResponse
    {
        try {
            $products = $this->productService->index();

            return response()->json([
                'status' => true,
                'message' => 'Products fetched successfully.',
                'data' => $products,
            ], 200);

        } catch (Throwable $e) {
            Log::error('Product fetching failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch products.',
            ], 500);
        }
    }

    // GET SINGLE PRODUCT BY ID
    public function show(int $id): JsonResponse
    {
        try {
            $product = $this->productService->show($id);

            return response()->json([
                'status' => true,
                'message' => 'Product fetched successfully.',
                'data' => $product,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
            ], 404);

        } catch (Throwable $e) {
            Log::error('Product fetching failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch product.',
            ], 500);
        }
    }

    // UPDATE PRODUCT
    public function update(ProductRequest $request, int $id): JsonResponse
    {
        try {
            $product = $this->productService->update(
                $id,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Product updated successfully.',
                'data' => $product,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
            ], 404);

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (Throwable $e) {
            Log::error('Product update failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to update product.',
            ], 500);
        }
    }

    // DELETE PRODUCT
    public function delete(int $id): JsonResponse
    {
        try {
            $this->productService->delete($id);

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully.',
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
            ], 404);

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (Throwable $e) {
            Log::error('Product deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to delete product.',
            ], 500);
        }
    }
}
