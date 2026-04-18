<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Menampilkan form checkout
    public function index()
    {
        $cart = auth()->user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('customer.cart.index')->with('error', 'Your cart is empty!');
        }

        return view('customer.checkout.index', compact('cart'));
    }

    // Memproses order
    public function process(Request $request)
    {
        $cart = auth()->user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('customer.cart.index')->with('error', 'Cart is empty!');
        }

        $request->validate([
            'shipping_address' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Hitung total
            $totalPrice = 0;
            foreach ($cart->items as $item) {
                $totalPrice += $item->quantity * $item->productOption->product->price;
            }

            // Buat order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => $totalPrice,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
            ]);

            // Buat order items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_option_id' => $item->product_option_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->productOption->product->price,
                ]);

                // Kurangi stok
                $item->productOption->decrement('stock', $item->quantity);
            }

            // Ubah status cart dan buat cart baru
            $cart->update(['status' => 'checkout']);
            
            Cart::create([
                'user_id' => auth()->id(),
                'status' => 'active'
            ]);

            DB::commit();

            return redirect()->route('customer.orders.index')
                ->with('success', 'Order placed successfully! Order Number: ' . $order->order_number);
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('cart.index')
                ->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }
}
