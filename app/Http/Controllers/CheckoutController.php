<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    //
    public function show()
    {
        $cartItems = session()->get('cart', []);
        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('product.checkout', compact('cartItems', 'subtotal'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'phone' => 'required|string',
        ]);

        // You can store the order in DB here

        session()->forget('cart'); // Clear cart after order

        return redirect()->route('dashboard')->with('success', 'Order placed successfully!');
    }
}
