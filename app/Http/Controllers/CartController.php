<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;

class CartController extends Controller
{
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_option_id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::findOrFail($id);

        $item->product_option_id = $request->product_option_id;
        $item->quantity = $request->quantity;
        $item->save();

        return back()->with('success', 'Cart berhasil diupdate!');
    }
}