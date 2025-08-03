<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\AdminMiddleware;





Route::middleware('auth', 'admin')->group(function () {
  Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

  Route::resource('/admin/product', ProductController::class);
});
