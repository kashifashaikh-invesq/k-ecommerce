<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use RuntimeException;
use Throwable;

class AuthService
{

    // REGISTER
    public function register(array $data): array
    {
        try {
            return DB::transaction(function () use ($data) {

                // Find the Customer role
                $customerRole = Role::where('slug', 'customer')->first();

                if (!$customerRole) {
                    throw new RuntimeException('Customer role not found.');
                }

                // Create new customer
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role_id' => $customerRole->id,
                ]);

                // Generate Sanctum token
                $token = $user->createToken('auth_token')->plainTextToken;

                return [
                    'user' => $user,
                    'token' => $token,
                ];
            });
        } catch (Throwable $e) {

            Log::error('Registration failed: ' . $e->getMessage());

            throw $e;
        }
    }

    // LOGIN
    public function login(array $data): array
    {
        try {

            $user = User::with('role')
                ->where('email', $data['email'])
                ->first();
            
            if (!$user || !Hash::check($data['password'], $user->password)) {
                throw new RuntimeException('Invalid email or password.');
            }
           

            // Initially allow only Super Admin
            if (!$user->role) {
                throw new RuntimeException('User role not assigned.');
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        } catch (Throwable $e) {

            Log::error('Login failed: ' . $e->getMessage());

            throw $e;
        }
    }

    // LOGOUT
    public function logout(User $user): bool
    {
        try {

            $currentToken = $user->currentAccessToken();

            if (!$currentToken instanceof PersonalAccessToken) {
                throw new RuntimeException('No valid API token found.');
            }

            $currentToken->delete();

            return true;
        } catch (Throwable $e) {

            Log::error('Logout failed: ' . $e->getMessage());

            throw $e;
        }
    }
}
