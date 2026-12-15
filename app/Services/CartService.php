<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CartService
{
    // ADD PRODUCT TO CART
    public function store(User $user, array $data): Cart
    {
         Log::info('Cart data received:', $data);
       
        return DB::transaction(function () use ($user, $data) {

            $product = Product::findOrFail($data['product_id']);
            
           
            if (!$product->is_active) {
                throw new RuntimeException('This product is not available.');
            }

            $cart = Cart::firstOrCreate([
                'user_id' => $user->id
            ]);

            $cartItem = $cart->items()
                ->where('product_id', $product->id)
                ->first();

        

            $quantity = $data['quantity'];

            if ($cartItem) {
                $quantity += $cartItem->quantity;
            }

            if ($quantity > $product->stock_quantity) {
                throw new RuntimeException('Insufficient product stock.');
            }

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $quantity]
            );

            return $cart->load('items.product');
        });
    }

    // VIEW CART
    public function index(User $user): ?Cart
    {
        return Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();
    }

    // UPDATE CART ITEM
    public function update(User $user, int $itemId, array $data): Cart
    {
        $cart = Cart::where('user_id', $user->id)->firstOrFail();

        $cartItem = $cart->items()->findOrFail($itemId);

        $product = $cartItem->product;

        if ($data['quantity'] > $product->stock_quantity) {
            throw new RuntimeException('Insufficient product stock.');
        }

        $cartItem->update([
            'quantity' => $data['quantity']
        ]);

        return $cart->load('items.product');
    }

    // REMOVE PRODUCT FROM CART
    public function delete(User $user, int $itemId): Cart
    {
        $cart = Cart::where('user_id', $user->id)->firstOrFail();

        $cart->items()->findOrFail($itemId)->delete();

        return $cart->load('items.product');
    }

    // CLEAR CART
    public function clear(User $user): bool
    {
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return true;
        }

        $cart->items()->delete();

        return true;
    }
}
