<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        return ['order_id' => Order::factory(), 'product_id' => Product::factory(), 'quantity' => 2, 'unit_price' => fn (array $attributes) => Product::findOrFail($attributes['product_id'])->price];
    }
}
