<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();

        return match ($action) {
            'store' =>[ 
                'shipping_address' => 'required|array',

                'shipping_address.name' => 'required|string|max:150',
                'shipping_address.phone' => 'required|string|max:25',
                'shipping_address.street' => 'required|string|max:190',
                'shipping_address.house_number' => 'nullable|string|max:50',
                'shipping_address.postal_code' => 'required|string|max:20',
                'shipping_address.city' => 'required|string|max:100',
                'shipping_address.state' => 'required|string|max:100',
                'shipping_address.country' => 'required|string|max:100',
                'payment_method' => 'required|in:card,upi,netbanking,wallet,cod',
            ],

            'update' =>[ 
                'shipping_address' => 'sometimes|required|array',

                'shipping_address.name' => 'sometimes|required|string|max:150',
                'shipping_address.phone' => 'sometimes|required|string|max:25',
                'shipping_address.street' => 'sometimes|required|string|max:190',
                'shipping_address.house_number' => 'sometimes|nullable|string|max:50',
                'shipping_address.postal_code' => 'sometimes|required|string|max:20',
                'shipping_address.city' => 'sometimes|required|string|max:100',
                'shipping_address.state' => 'sometimes|required|string|max:100',
                'shipping_address.country' => 'sometimes|required|string|max:100',
                'payment_method' => 'sometimes|required|in:card,upi,netbanking,wallet,cod',
            ],

            default => [],

       
           
        };
    }
}
