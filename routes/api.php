<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ShippingController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes - Basreng E-Commerce
|--------------------------------------------------------------------------
|a
| Middleware:
|   auth:sanctum  → user harus login
|   admin         → user harus login & ber-role admin
|
*/

// ─── Auth (publik) ────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });
});

// ─── Produk (GET publik, POST/PUT/DELETE admin) ───────────────────────────────
Route::prefix('products')->group(function () {
    Route::get('/',    [ProductController::class, 'index']);
    Route::get('/{id}', [ProductController::class, 'show']);
});

// ─── Shipping / Ongkir (publik) ───────────────────────────────────────────────
Route::prefix('shipping')->group(function () {
    Route::get('/provinsi',                  [ShippingController::class, 'getProvinsi']);
    Route::get('/kabupaten/{idProvinsi}',    [ShippingController::class, 'getKabupaten']);
    Route::get('/kecamatan/{idKabupaten}',   [ShippingController::class, 'getKecamatan']);
    Route::get('/kelurahan/{idKecamatan}',   [ShippingController::class, 'getKelurahan']);
    Route::post('/cost',                     [ShippingController::class, 'checkCost']);
});

Route::get('/store/info', function () {
    return response()->json([
        'status'  => 'success',
        'message' => 'Info toko',
        'data'    => [
            'nama_toko'   => config('app.name'),
            'district_id' => config('app.store_district_id'),
        ],
    ]);
});

Route::post('/payment/notification', [PaymentController::class, 'handleNotification']);


// ─── User: butuh login ────────────────────────────────────────────────────────
Route::middleware(['auth:sanctum'])->group(function () {

    // Alamat user
    Route::prefix('user/addresses')->group(function () {
        Route::get('/',                        [AddressController::class, 'index']);
        Route::post('/',                       [AddressController::class, 'store']);
        Route::get('/{id}',                    [AddressController::class, 'show']);
        Route::put('/{id}',                    [AddressController::class, 'update']);
        Route::delete('/{id}',                 [AddressController::class, 'destroy']);
        Route::patch('/{id}/set-default',      [AddressController::class, 'setDefault']);
    });

    // Keranjang
    Route::prefix('cart')->group(function () {
        Route::get('/',                        [CartController::class, 'index']);
        Route::post('/items',                  [CartController::class, 'addItem']);
        Route::put('/items/{cartItemId}',      [CartController::class, 'updateItem']);
        Route::delete('/items/{cartItemId}',   [CartController::class, 'removeItem']);
        Route::delete('/clear',                [CartController::class, 'clear']);
    });

    // Transaksi user (lihat milik sendiri + checkout)
    Route::prefix('transactions')->group(function () {
        Route::get('/',           [TransactionController::class, 'index']);
        Route::get('/{id}',       [TransactionController::class, 'show']);
        Route::post('/',          [TransactionController::class, 'store']);           // buat langsung
        Route::post('/checkout',  [TransactionController::class, 'checkoutFromCart']); // dari keranjang
    });

    Route::post('/transactions/{id}/pay', [PaymentController::class, 'createSnapToken']);
});

// ─── Admin: butuh login + role admin ─────────────────────────────────────────
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {

    // CRUD User
    Route::prefix('users')->group(function () {
        Route::get('/',      [UserController::class, 'index']);
        Route::post('/',     [UserController::class, 'store']);
        Route::get('/{id}',  [UserController::class, 'show']);
        Route::put('/{id}',  [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });

    // CRUD Produk (admin)
    Route::prefix('products')->group(function () {
        Route::get('/',       [ProductController::class, 'adminIndex']);
        Route::post('/',      [ProductController::class, 'store']);
        Route::put('/{id}',   [ProductController::class, 'update']);
        Route::delete('/{id}', [ProductController::class, 'destroy']);
    });

    // Transaksi (admin: lihat semua, update status, hapus)
    Route::prefix('transactions')->group(function () {
        Route::get('/',                      [TransactionController::class, 'adminIndex']);
        Route::get('/{id}',                  [TransactionController::class, 'adminShow']);
        Route::patch('/{id}/status',         [TransactionController::class, 'updateStatus']);
        Route::delete('/{id}',               [TransactionController::class, 'destroy']);
    });
});