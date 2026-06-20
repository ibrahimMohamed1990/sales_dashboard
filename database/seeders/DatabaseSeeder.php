<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
{
    // Create products
    $products = Product::factory(50)->create();

    // Create orders
    $orders = Order::factory(100)->create();

    // Attach random items to each order
    foreach ($orders as $order) {

        $selectedProducts = $products->random(rand(1, 5));

        foreach ($selectedProducts as $product) {

            $quantity = rand(1, 5);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_price' => $quantity * $product->price,
            ]);
        }

        // Update order total
        $order->update([
            'total_amount' => $order->items()->sum('total_price')
        ]);
    }
}
}
