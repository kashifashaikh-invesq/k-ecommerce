<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    // ADD PRODUCT TO CART
    public function store(CartRequest $request): JsonResponse
    {
        try {
            $cart = $this->cartService->store(
                $request->user(),
                $request->validated()
            );
           

            return response()->json([
                'status' => true,
                'message' => 'Product added to cart successfully.',
                'data' => $cart
            ], 201);

    

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);

        } catch (Throwable $e) {
            Log::error('Cart creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to add product to cart.'
            ], 500);
        }
    }

    // VIEW CART
    public function index(): JsonResponse
    {
        try {
            $cart = $this->cartService->index(request()->user());

            return response()->json([
                'status' => true,
                'message' => 'Cart fetched successfully.',
                'data' => $cart
            ], 200);

        } catch (Throwable $e) {
            Log::error('Cart fetching failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch cart.'
            ], 500);
        }
    }

    // UPDATE CART ITEM
    public function update(CartRequest $request, int $itemId): JsonResponse
    {
        try {
            $cart = $this->cartService->update(
                $request->user(),
                $itemId,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Cart item updated successfully.',
                'data' => $cart
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Cart or cart item not found.'
            ], 404);

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);

        } catch (Throwable $e) {
            Log::error('Cart update failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to update cart.'
            ], 500);
        }
    }

    // REMOVE PRODUCT FROM CART
    public function delete(int $itemId): JsonResponse
    {
        try {
            $cart = $this->cartService->delete(
                request()->user(),
                $itemId
            );

            return response()->json([
                'status' => true,
                'message' => 'Product removed from cart.',
                'data' => $cart
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Cart or cart item not found.'
            ], 404);

        } catch (Throwable $e) {
            Log::error('Cart deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to remove product from cart.'
            ], 500);
        }
    }

    // CLEAR CART
    public function clear(): JsonResponse
    {
        try {
            $this->cartService->clear(request()->user());

            return response()->json([
                'status' => true,
                'message' => 'Cart cleared successfully.'
            ], 200);

        } catch (Throwable $e) {
            Log::error('Cart clearing failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to clear cart.'
            ], 500);
        }
    }
}
