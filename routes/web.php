<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AdminController;


Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'userIndex'])->name('shop');
Route::get('/blog', [CustomerController::class, 'blogs'])->name('blog');
Route::get('/about', [CustomerController::class, 'about'])->name('about');
Route::get('/contact', [CustomerController::class, 'contact'])->name('contact');


Route::view('/login', 'user.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('logingIn');
Route::view('/register', 'user.register')->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/checkout', fn() => view('user.checkout'))->middleware('auth');;
Route::get('/address/add', fn() => view('user.add-address'))->name('address.add')->middleware('auth');
Route::get('/orders',     fn() => view('user.orders'))->middleware('auth');
Route::get('/orders/{id}', fn() => view('user.order-detail'))->middleware('auth');

// User pages
Route::get('/cart', [CustomerController::class, 'cart'])->name('cart')->middleware('auth');

Route::middleware(['auth', 'checkAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/admin/user', [UserController::class, 'index'])->name('user.index');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/admin/product', [ProductController::class, 'adminIndex'])->name('product.index');
    Route::post('/admin/product', [ProductController::class, 'store'])->name('product.store');
    Route::put('/admin/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/admin/product/{id}', [ProductController::class, 'destroy'])->name('product.delete');

    Route::get('/admin/transaction', [TransactionController::class, 'adminIndex'])->name('transaction.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'adminShow'])->name('transactions.show');
    Route::patch('/transactions/{id}/status', [TransactionController::class, 'updateStatus'])->name('transactions.status');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});
