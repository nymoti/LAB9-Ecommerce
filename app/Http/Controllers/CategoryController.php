<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        return Category::orderBy('id')->paginate(10);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return response()->json($category, 201);
    }

    public function show(Category $category)
    {
        return $category;
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return $this->show($category);
    }

    public function destroy(Category $category)
    {
        if ($category->products()->whereHas('orderItems')->exists()) {
            return response()->json(['message' => 'Category contains products used in orders.'], 409);
        }

        $category->delete();

        return response()->noContent();
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $required = $category ? 'sometimes|required' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:255', Rule::unique('categories')->ignore($category?->id)],
            'description' => 'nullable|string',
        ]);
    }
}
