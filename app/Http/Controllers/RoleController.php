<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function store(RoleRequest $request)
    {

        try {
            $role = $this->roleService->store(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'Role created successfully.',
                'data' => $role
            ], 201);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Log::error('Role creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to create role.'
            ], 500);
        }
    }

    public function index()
    {
        try {
            $roles = $this->roleService->index();

            return response()->json([
                'status' => true,
                'message' => 'Role fetched successfully.',
                'data' => $roles,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Roles fetched failed:' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch roles.'
            ], 500);
        }
    }

    public function show(int $id)
    {
        try {
            $role = $this->roleService->show($id);

            return response()->json([
                'status' => true,
                'message' => 'Role fetched successfully',
                'data' => $role
            ]);
        } catch (\Throwable $e) {
            Log::error('role fetched failed:' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch role'
            ], 500);
        }
    }

    public function update(RoleRequest $request, int $id): JsonResponse
    {
        try {
            $role = $this->roleService->update(
                $id,
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => 'role updated successfilly',
                'data' => $role
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found',
            ], 404);
        } catch (\Throwable $e) {
            Log::error('Role update failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'unable to update role',
            ], 500);
        }
    }

    // DELETE USER
    public function delete(int $id): JsonResponse
    {
        try {
            $this->roleService->delete($id);

            return response()->json([
                'status' => true,
                'message' => 'Role deleted successfully.',
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found.',
            ], 404);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);
        } catch (Throwable $e) {
            Log::error('Role deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Unable to delete role.',
            ], 500);
        }
    }
}
