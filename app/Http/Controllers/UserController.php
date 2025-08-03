<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    // public function showIndex()
    // {
    //     return view('dashboard');
    // }
    public function showIndex()
    {
        $featuredProducts = Product::where('is_featured', '1')->latest()->take(6)->get(); // or paginate
        return view('dashboard', compact('featuredProducts'));
    }
    public function showProduct()
    {
        $products = Product::latest()->get();
        return view('product', compact('products'));
    }
    public function showCart()
    {
        return view('cart', compact('cart', 'total'));
    }
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }
}
