<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductOption;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart;
        
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => auth()->id(),
                'status' => 'active'
            ]);
        }

        $cart->load('items.productOption.product');

        return view('customer.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_option_id' => 'required|exists:product_options,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $productOption = ProductOption::findOrFail($request->product_option_id);

        // Check stock
        if ($productOption->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        // Get or create cart
        $cart = auth()->user()->cart;
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => auth()->id(),
                'status' => 'active'
            ]);
        }

        // Check if item already in cart
        $cartItem = $cart->items()->where('product_option_id', $request->product_option_id)->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($newQuantity > $productOption->stock) {
                return back()->with('error', 'Cannot add more. Stock limit reached.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Add new item
            $cart->items()->create([
                'product_option_id' => $request->product_option_id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->route('customer.cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        // Check stock
        if ($request->quantity > $cartItem->productOption->stock) {
            return back()->with('error', 'Quantity exceeds available stock.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
