<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer',
            'sort' => 'sometimes|in:id,name,price,stock',
            'direction' => 'sometimes|in:asc,desc',
        ]);

        return Product::query()
            ->when(isset($filters['category_id']), fn ($query) => $query->where('category_id', $filters['category_id']))
            ->when(isset($filters['search']), fn ($query) => $query->search($filters['search']))
            ->orderBy($filters['sort'] ?? 'id', $filters['direction'] ?? 'asc')
            ->orderBy('id')
            ->paginate(10)->withQueryString();
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, true));

        return $this->show($product);
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return response()->json(['message' => 'Product belongs to an order.'], 409);
        }

        $product->delete();

        return response()->noContent();
    }

    private function validated(Request $request, bool $update = false): array
    {
        $required = $update ? 'sometimes|required' : 'required';

        return $request->validate([
            'category_id' => [$required, 'integer', 'exists:categories,id'],
            'name' => [$required, 'string', 'max:255'],
            'price' => [$required, 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'stock' => [$required, 'integer', 'min:0', 'max:2147483647'],
            'description' => 'nullable|string',
        ]);
    }
}
