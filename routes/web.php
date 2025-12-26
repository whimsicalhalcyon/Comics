<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PageController::class, 'welcome'])->name('welcome');
Route::get('/registration', [\App\Http\Controllers\PageController::class, 'registration'])->name('registration');
Route::post('/reg', [\App\Http\Controllers\UserController::class, 'reg'])->name('reg');
Route::get('/authorization', [\App\Http\Controllers\PageController::class, 'authorization'])->name('authorization');
Route::post('/auth', [\App\Http\Controllers\UserController::class, 'auth'])->name('auth');
Route::get('/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::get('/category/index', [\App\Http\Controllers\CategoryController::class, 'index'])->name('admin.category.index');
    Route::post('/category/store', [\App\Http\Controllers\CategoryController::class, 'store'])->name('admin.category.store');
    Route::delete('/category/delete{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('admin.category.destroy');

    Route::get('/product/index', [\App\Http\Controllers\ProductController::class, 'index'])->name('admin.product.index');
    Route::get('/product/create', [\App\Http\Controllers\ProductController::class, 'create'])->name('admin.product.create');
    Route::post('/product/store', [\App\Http\Controllers\ProductController::class, 'store'])->name('admin.product.store');
    Route::delete('/product/delete{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('admin.product.destroy');
    Route::get('/product/edit{product}', [\App\Http\Controllers\ProductController::class, 'edit'])->name('admin.product.edit');
    Route::put('/product/update{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('admin.product.update');
    Route::get('/admin/order/index', [\App\Http\Controllers\OrderController::class, 'show'])->name('admin.order.index');
    Route::put('/admin/confirmed/{order}', [\App\Http\Controllers\OrderController::class, 'update'])->name('admin.confirmed');
    Route::put('/admin/canseled/{order}', [\App\Http\Controllers\OrderController::class, 'edit'])->name('admin.canseled');

});

Route::get('/about', [\App\Http\Controllers\PageController::class, 'about'])->name('about');
Route::get('/catalogue', [\App\Http\Controllers\PageController::class, 'catalogue'])->name('catalogue');
Route::get('/map', [\App\Http\Controllers\PageController::class, 'map'])->name('map');
Route::get('/sorted', [\App\Http\Controllers\ProductController::class, 'sorted'])->name('sorted');
Route::get('/more{product}', [\App\Http\Controllers\PageController::class, 'more'])->name('more');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{product}', [\App\Http\Controllers\CartController::class, 'addCart'])->name('cart.addCart');
Route::put('/cart/decrement/{product}', [\App\Http\Controllers\CartController::class, 'decrement'])->name('cart.decrementCart');
Route::delete('/cart/deleteCart/{product}', [\App\Http\Controllers\CartController::class, 'delete'])->name('cart.deleteCart');
Route::post('/cart/submitOrder', [\App\Http\Controllers\OrderController::class, 'submitOrder'])->name('submitOrder');
Route::delete('/cart/orderDelete/{order}', [\App\Http\Controllers\OrderController::class, 'delete'])->name('order.orderDelete');
Route::get('/order', [\App\Http\Controllers\OrderController::class, 'index'])->name('order');


