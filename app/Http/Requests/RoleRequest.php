<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        $roleId = $this->route('id');

        return match ($action) {
            'store' => [
                'name' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('roles', 'name')->ignore($roleId),
                ],
                'permissions' => 'required|array',
                'permissions.*' => [
                    'required',
                    'string',
                    'max:100',
                    'distinct',
                ],
            ],

            'update' => [
                'name' => [
                    'sometimes',
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('roles', 'name')->ignore($roleId),
                ],
                'permissions' => 'sometimes|required|array',
                'permissions.*' => [
                    'sometimes',
                    'required',
                    'string',
                    'max:100',
                    'distinct',
                ],

            ],

            default => [],
        };
    }
}
