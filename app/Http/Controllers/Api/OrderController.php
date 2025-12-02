<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * POST /api/v1/orders
     * Membuat order baru dengan validasi kompleks
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|min:3|max:100',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|min:10|max:15',
            'shipping_address' => 'required|string|min:10|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string|max:500'
        ]);
        
        // Simulasi kalkulasi
        $subtotal = 0;
        $orderItems = [];
        
        foreach ($validated['items'] as $item) {
            // Simulasi harga produk
            $price = rand(100000, 5000000);
            $itemTotal = $price * $item['quantity'];
            $subtotal += $itemTotal;
            
            $orderItems[] = [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $price,
                'total' => $itemTotal
            ];
        }
        
        $tax = $subtotal * 0.11; // PPN 11%
        $shipping = 25000;
        $grandTotal = $subtotal + $tax + $shipping;
        
        $order = [
            'order_id' => 'ORD-' . strtoupper(uniqid()),
            'customer' => [
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone']
            ],
            'shipping_address' => $validated['shipping_address'],
            'items' => $orderItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'grand_total' => $grandTotal,
            'status' => 'pending',
            'created_at' => now()->toDateTimeString()
        ];
        
        return response()->json([
            'status' => 'success',
            'message' => 'Order berhasil dibuat',
            'data' => $order
        ], 201);
    }

    /**
     * GET /api/v1/orders/{id}/status
     * Cek status order
     */
    public function status(string $id)
    {
        // Simulasi status
        $statuses = ['pending', 'processing', 'shipped', 'delivered'];
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'order_id' => $id,
                'status' => $statuses[array_rand($statuses)],
                'last_updated' => now()->toDateTimeString()
            ]
        ]);
    }
}