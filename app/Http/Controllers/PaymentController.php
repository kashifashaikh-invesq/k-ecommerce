<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    // CREATE PAYMENT
    public function store(PaymentRequest $request): JsonResponse
    {
        try {
            $payment = $this->paymentService->store(
                $request->user(),
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Payment created successfully.',
                'data' => $payment
            ], 201);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found.'
            ], 404);

        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);

        } catch (Throwable $e) {
            Log::error('Payment creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to create payment.'
            ], 500);
        }
    }

    // LIST PAYMENTS
    public function index(): JsonResponse
    {
        try {
            $payments = $this->paymentService->index(request()->user());

            return response()->json([
                'status' => true,
                'message' => 'Payments fetched successfully.',
                'data' => $payments
            ], 200);

        } catch (Throwable $e) {
            Log::error('Payment fetching failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch payments.'
            ], 500);
        }
    }

    // SHOW PAYMENT
    public function show(int $id): JsonResponse
    {
        try {
            $payment = $this->paymentService->show(
                request()->user(),
                $id
            );

            return response()->json([
                'status' => true,
                'message' => 'Payment fetched successfully.',
                'data' => $payment
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Payment not found.'
            ], 404);

        } catch (Throwable $e) {
            Log::error('Payment show failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch payment.'
            ], 500);
        }
    }
}