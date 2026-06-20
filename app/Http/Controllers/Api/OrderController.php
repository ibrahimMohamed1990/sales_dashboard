<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        // Use a transaction so if one item fails, the whole order fails safely
        return DB::transaction(function () use ($request) {
            
            $order = Order::create([
                'external_order_id' => $request->external_order_id,
                'sales_channel' => $request->sales_channel,
                'total_amount' => $request->total_amount,
                'ordered_at' => $request->ordered_at,
            ]);

            foreach ($request->items as $item) {
                // Look up product by SKU
                $product = Product::where('sku', $item['sku'])->first();

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return response()->json([
                'message' => 'Order received successfully',
                'order_id' => $order->id
            ], 201);
        });
    }
}