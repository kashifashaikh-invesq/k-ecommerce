<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        

        return match ($action) {
            'store' => [
                'name' => 'required|string|max:150',
                'description' => 'nullable|string',
                'is_active'=> 'required|boolean',
            ],

            'update' => [
                'name' => 'sometimes|required|string|max:150',
                'description' => 'sometimes|required|string',
                'is_active' => 'sometimes|required|boolean',
            ],

            default => [],
        };
    }
}
