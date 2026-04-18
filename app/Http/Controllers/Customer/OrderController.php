<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order; // WAJIB ADA
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Pastikan order ini milik user yang login agar tidak bisa intip punya orang lain
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.productOption.product']);
        return view('customer.orders.show', compact('order'));
    }
}