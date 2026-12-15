<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;

class PaymentService
{
    // LIST PAYMENTS
    public function index(User $user)
    {
        $query = Payment::with('order');

        // Admin and Super Admin can see all payments
        if (!in_array($user->role->slug, ['admin', 'super_admin'])) {
            $query->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query->latest()->get();
    }

    // SHOW PARTICULAR PAYMENT
    public function show(User $user, int $id): Payment
    {
        $query = Payment::with('order');

        // Other roles can only see their own payments
        if (!in_array($user->role->slug, ['admin', 'super_admin'])) {
            $query->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query->findOrFail($id);
    }
}
