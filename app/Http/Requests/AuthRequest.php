<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();

        return match ($action) {

            // REGISTER
            'register' => [
                'name' => 'required|string|max:150',
                'email' => 'required|email|max:190|unique:users,email',
                'password' => 'required|string|min:6|confirmed',

                // Profile information
                'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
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

            // LOGIN
            'login' => [
                'email' => 'required|email|max:190',
                'password' => 'required|string|min:6',
            ],

            // LOGOUT
            'logout' => [],

            default => [],
        };
    }
}
