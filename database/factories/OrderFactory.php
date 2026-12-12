<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return ['client_id' => Client::factory(), 'status' => 'pending', 'total_amount' => 0];
    }

    public function withItems(int $count = 1): static
    {
        return $this->has(OrderItemFactory::new()->count($count), 'items')->afterCreating(function ($order) {
            $order->update(['total_amount' => $order->items()->selectRaw('SUM(quantity * unit_price) as total')->value('total') ?? 0]);
        });
    }
}
