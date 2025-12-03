<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1'
        ]);

        $order = Order::create($validated);

        return response()->json([
            'status' => 'success',
            'order' => [
                'id' => $order->id,
                'product' => $order->product,
                'quantity' => $order->quantity
            ]
        ], 201);
    }

    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'order' => [
                'id' => $order->id,
                'product' => $order->product,
                'quantity' => $order->quantity
            ]
        ]);
    }
}