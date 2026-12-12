<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_uses_catalog_price_and_exposes_its_relations(): void
    {
        $client = Client::factory()->create();
        $product = Product::factory()->create(['price' => '12.35']);
        $response = $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'total_amount' => 1,
            'items' => [['product_id' => $product->id, 'quantity' => 3, 'unit_price' => 1]],
        ])->assertCreated()
            ->assertJsonPath('message', 'Order created successfully')
            ->assertJsonPath('data.total_amount', '37.05')
            ->assertJsonPath('data.items.0.unit_price', '12.35')
            ->assertJsonPath('data.items.0.product.id', $product->id);

        $order = Order::findOrFail($response->json('data.id'));
        $this->assertTrue($order->client->is($client));
        $this->assertTrue($order->items->first()->product->is($product));
        $this->assertTrue($client->orders->contains($order));
        $this->deleteJson('/api/products/'.$product->id)->assertConflict();
        $this->deleteJson('/api/orders/'.$order->id)->assertNoContent();
        $this->assertDatabaseMissing('order_items', ['order_id' => $order->id]);
    }

    public function test_order_factory_sets_total_from_its_items(): void
    {
        $order = Order::factory()->withItems(2)->create();
        $total = $order->items->sum(fn ($item) => $item->quantity * (float) $item->unit_price);

        $this->assertSame(number_format($total, 2, '.', ''), $order->total_amount);
    }
}
