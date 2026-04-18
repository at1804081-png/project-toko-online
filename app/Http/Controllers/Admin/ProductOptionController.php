<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Http\Request;

class ProductOptionController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'size' => 'required|string|max:10',
            'color' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
        ]);

        $product->options()->create($validated);

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Product variant added successfully!');
    }

    public function destroy(Product $product, ProductOption $option)
    {
        $option->delete();

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Product variant deleted successfully!');
    }
}
