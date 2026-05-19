<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductOption;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'options');

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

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

    // ✅ PINDAHKAN KE SINI
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required'
        ]);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $request->description
        ]);

        // hapus variant lama
        $product->options()->delete();

        // simpan variant baru
        if ($request->variants) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['color']) && !empty($variant['size'])) {
                    ProductOption::create([
                        'product_id' => $product->id,
                        'color' => $variant['color'],
                        'size' => $variant['size'],
                        'stock' => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }
}