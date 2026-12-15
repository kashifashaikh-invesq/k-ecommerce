<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
   // CREATE ORDER
    public function store(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {

            // Get customer's cart
            $cart = Cart::with('items.product')
                ->where('user_id', $user->id)
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw new RuntimeException('Your cart is empty.');
            }

            // Calculate total amount
            $total = 0;

            foreach ($cart->items as $item) {

                $product = $item->product;

                if (!$product->is_active) {
                    throw new RuntimeException($product->name . ' is not available.');
                }

                if ($item->quantity > $product->stock_quantity) {
                    throw new RuntimeException('Insufficient stock for ' . $product->name);
                }

                $total += $product->price * $item->quantity;
            }

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'user_id' => $user->id,
                'status' => 'pending',
                'subtotal' => $total,
                'total_amount' => $total,
                'shipping_address' => $data['shipping_address'],
                'placed_at' => now(),
            ]);

            // CREATE PAYMENT
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'amount' => $order->total_amount,
                'status' => 'pending',
            ]);

            // Save order products
            foreach ($cart->items as $item) {

                $product = $item->product;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $product->price * $item->quantity,
                ]);

                // Reduce product stock
                $product->decrement('stock_quantity', $item->quantity);
            }

            // Clear cart
            $cart->items()->delete();

            return $order->load('items.product', 'payments');
        });
    }

   
    // SHOW ORDERS
    public function index(User $user)
    {
        $query = Order::with('items.product');

        // Admin and Super Admin can see all orders
        if (!in_array($user->role->slug, ['admin', 'super_admin'])) {
            $query->where('user_id', $user->id);
        }

        return $query->latest()->get();
    }


    // SHOW PARTICULAR ORDER
    public function show(User $user, int $id): Order
    {
        $query = Order::with('items.product');

        // Only Admin and Super Admin can see every user's order
        if (!in_array($user->role->slug, ['admin', 'super_admin'])) {
            $query->where('user_id', $user->id);
        }

        return $query->findOrFail($id);
    }

}
