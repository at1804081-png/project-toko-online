<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'options');

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::withCount('products')->get();

        return view('customer.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category', 'options');
        
        // Group variants by color
        $colors = $product->options->unique('color')->pluck('color');
        $sizes = $product->options->unique('size')->pluck('size');

        return view('customer.products.show', compact('product', 'colors', 'sizes'));
    }

    public function getStock(Request $request, Product $product)
    {
        $option = $product->options()
            ->where('size', $request->size)
            ->where('color', $request->color)
            ->first();

        return response()->json([
            'stock' => $option ? $option->stock : 0,
            'option_id' => $option ? $option->id : null
        ]);
    }
}
