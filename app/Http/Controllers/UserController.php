<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // GET ALL USERS
    public function index(): JsonResponse
    {
        try {
            $users = $this->userService->index();

            return response()->json([
                'status' => true,
                'message' => 'Users fetched successfully.',
                'data' => $users,
            ], 200);

        } catch (Throwable $e) {

            Log::error('Users fetch failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch users.',
            ], 500);
        }
    }

    // GET USER BY ID
    public function show(int $id): JsonResponse
    {
        try {
            $user = $this->userService->show($id);

            return response()->json([
                'status' => true,
                'message' => 'User fetched successfully.',
                'data' => $user,
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);

        } catch (Throwable $e) {

            Log::error('User fetch failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch user.',
            ], 500);
        }
    }

    // CREATE USER
    public function store(UserRequest $request): JsonResponse
    {
        try {
            $user = $this->userService->store(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'User created successfully.',
                'data' => $user,
            ], 201);

        } catch (Throwable $e) {

            Log::error('User creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to create user.',
            ], 500);
        }
    }

    // PARTIAL UPDATE USER
    public function update(UserRequest $request,int $id): JsonResponse
    {
        try {
            $user = $this->userService->update(
                $id,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'User updated successfully.',
                'data' => $user,
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);

        } catch (Throwable $e) {

            Log::error('User update failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to update user.',
            ], 500);
        }
    }

    // DELETE USER
    public function delete(int $id): JsonResponse
    {
        try {
            $this->userService->delete($id);

            return response()->json([
                'status' => true,
                'message' => 'User deleted successfully.',
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);

        } catch (RuntimeException $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (Throwable $e) {

            Log::error('User deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to delete user.',
            ], 500);
        }
    }
}
