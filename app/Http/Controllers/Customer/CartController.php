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
                'status'  => 'active'
            ]);
        }

        $cart->load('items.productOption.product');

        return view('customer.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_option_id' => 'required|exists:product_options,id',
            'quantity'          => 'required|integer|min:1'
        ]);

        $productOption = ProductOption::findOrFail($request->product_option_id);

        if ($productOption->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = auth()->user()->cart;

        if (!$cart) {
            $cart = Cart::create([
                'user_id' => auth()->id(),
                'status'  => 'active'
            ]);
        }

        $cartItem = $cart->items()
                         ->where('product_option_id', $request->product_option_id)
                         ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;

            if ($newQuantity > $productOption->stock) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_option_id' => $request->product_option_id,
                'quantity'          => $request->quantity
            ]);
        }

        return redirect()->route('customer.cart.index')
                         ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $productOption = $cartItem->productOption;

        if ($request->quantity > $productOption->stock) {
            return back()->with('error', 'Quantity melebihi stok tersedia.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang berhasil diupdate!');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Produk dihapus dari keranjang!');
    }
}