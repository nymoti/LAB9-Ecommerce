<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return OrderResource::collection(Order::with('items.product')->orderBy('id')->paginate(10));
    }

    public function store(StoreOrderRequest $request)
    {
        $input = $request->validated();
        $order = DB::transaction(function () use ($input) {
            $products = Product::whereKey(array_column($input['items'], 'product_id'))->get()->keyBy('id');
            $order = Order::create(['client_id' => $input['client_id'], 'status' => 'pending']);
            $totalCents = 0;

            foreach ($input['items'] as $item) {
                $price = $products[$item['product_id']]->price;
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $price,
                ]);
                $totalCents += (int) str_replace('.', '', $price) * $item['quantity'];
            }

            $order->update(['total_amount' => sprintf('%d.%02d', intdiv($totalCents, 100), $totalCents % 100)]);

            return $order->load('items.product');
        });

        return (new OrderResource($order))
            ->additional(['message' => 'Order created successfully'])
            ->response()->setStatusCode(201);
    }

    public function show(Order $order)
    {
        return new OrderResource($order->load('items.product'));
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->validate(['status' => 'required|in:pending,paid,shipped,cancelled']));

        return $this->show($order);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
