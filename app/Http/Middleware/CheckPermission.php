<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$permissions
    ): Response {
        $user = $request->user();

        if (!$user || !$user->role) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $userPermissions = $user->role->permissions ?? [];

        // Super Admin has all permissions
        if (in_array('All', $userPermissions)) {
            return $next($request);
        }

        // Allow if the user has at least one required permission
        foreach ($permissions as $permission) {
            if (in_array($permission, $userPermissions)) {
                return $next($request);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'You do not have permission to perform this action.',
        ], 403);
    }
}
