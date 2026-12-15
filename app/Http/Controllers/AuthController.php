<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Services\AuthService;
use RuntimeException;
use Throwable;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // REGISTER
    public function register(AuthRequest $request)
    {
        try {
            $result = $this->authService->register(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Registration successful.',
                'data' => [
                    'user' => $result['user'],
                    'token' => $result['token'],
                ],
            ], 201);
        } catch (Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'Registration failed. Please try again.',
            ], 500);
        }
    }

    // LOGIN
    public function login(AuthRequest $request)
    {
        try {
            $result = $this->authService->login(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Login successful.',
                'data' => [
                    'user' => $result['user'],
                    'token' => $result['token'],
                ],
            ], 200);
        } catch (RuntimeException $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        } catch (Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    // LOGOUT
    public function logout(Request $request)
    {
        try {
            $this->authService->logout($request->user());

            return response()->json([
                'status' => true,
                'message' => 'Logout successful.',
            ], 200);
        } catch (Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'Logout failed.',
            ], 500);
        }
    }
}
