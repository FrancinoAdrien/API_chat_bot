<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return Order::query()
            ->with(['customer', 'items.product'])
            ->latest('ordered_at')
            ->paginate($validated['per_page'] ?? 15);
    }

    public function show(Order $order): Order
    {
        return $order->load(['customer', 'items.product']);
    }
}
