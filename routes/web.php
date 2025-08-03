<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;


use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('dashboard');
// });

// Route::get('/admin/dashboard', function () {
//     return view('admin.product.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';

//for product controller


//for user to see home page and products

Route::get('/', [UserController::class, 'showIndex'])->name('dashboard');
Route::get('/products', [UserController::class, 'showProduct'])->name('show.products');
Route::get('/products/{id}', [UserController::class, 'show'])->name('products.show');
Route::get('/cart', [CartController::class, 'index'])->name('show.cart');



Route::middleware('auth')->group(function () {
    Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});


Route::get('/check-products', function () {
    return \App\Models\Product::select('id', 'name', 'is_featured')->get();
});
