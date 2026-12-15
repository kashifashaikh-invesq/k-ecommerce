<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use RuntimeException;
use Throwable;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    // CREATE ORDER
    public function store(OrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->store(
                $request->user(),
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Order placed successfully.',
                'data' => $order
            ], 201);

        } catch (RuntimeException $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);

        } catch (Throwable $e) {

            Log::error('Order creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to place order.'
            ], 500);
        }
    }

    // SHOW ALL ORDERS
    public function index(): JsonResponse
    {
        try {
            $orders = $this->orderService->index(request()->user());

            return response()->json([
                'status' => true,
                'message' => 'Orders fetched successfully.',
                'data' => $orders
            ], 200);

        } catch (Throwable $e) {

            Log::error('Order fetching failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch orders.'
            ], 500);
        }
    }

    // SHOW PARTICULAR ORDER
    public function show(int $id): JsonResponse
    {
        try {
            $order = $this->orderService->show(
                request()->user(),
                $id
            );

            return response()->json([
                'status' => true,
                'message' => 'Order fetched successfully.',
                'data' => $order
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Order not found.'
            ], 404);

        } catch (Throwable $e) {

            Log::error('Order show failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch order.'
            ], 500);
        }
    }
}
