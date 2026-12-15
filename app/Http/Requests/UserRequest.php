<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Role;
use App\Models\User;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $loggedInUser = $this->user();

        if (!$loggedInUser) {
            return false;
        }

        // Super Admin can manage all users
        if ($loggedInUser->role?->slug === 'super_admin') {
            return true;
        }

        // Other users cannot create or assign Super Admin
        $superAdminId = Role::where('slug', 'super_admin')->value('id');

        $targetUser = User::find($this->route('id'));

        return (int) $this->input('role_id') !== (int) $superAdminId
            && $targetUser?->role?->slug !== 'super_admin';
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        $id = $this->route('id');

        return match ($action) {

            // CREATE USER
            'store' => [
                'name' => 'required|string|max:150',
                'email' => 'required|email|max:190|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'role_id' => 'required|exists:roles,id',

                // Profile information
                'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'phone' => 'nullable|string|max:25',
                'date_of_birth' => 'nullable|date|before_or_equal:today',
                'gender' => 'nullable|string|max:30',
                'bio' => 'nullable|string',

                // Address information
                'street' => 'nullable|string|max:190',
                'house_number' => 'nullable|string|max:50',
                'postal_code' => 'nullable|string|max:20',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'country' => 'nullable|string|max:100',
            ],

            // PARTIAL UPDATE USER
            'update' => [
                'name' => 'sometimes|required|string|max:150',
                'email' => [
                    'sometimes',
                    'required',
                    'email',
                    'max:190',
                    Rule::unique('users', 'email')->ignore($id),
                ],
                'password' => 'sometimes|required|string|min:6|confirmed',
                'role_id' => 'sometimes|required|exists:roles,id',

                // Profile information
                'profile_picture' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'phone' => 'sometimes|nullable|string|max:25',
                'date_of_birth' => 'sometimes|nullable|date|before_or_equal:today',
                'gender' => 'sometimes|nullable|string|max:30',
                'bio' => 'sometimes|nullable|string',

                // Address information
                'street' => 'sometimes|nullable|string|max:190',
                'house_number' => 'sometimes|nullable|string|max:50',
                'postal_code' => 'sometimes|nullable|string|max:20',
                'city' => 'sometimes|nullable|string|max:100',
                'state' => 'sometimes|nullable|string|max:100',
                'country' => 'sometimes|nullable|string|max:100',
            ],

            default => [],
        };
    }
}
