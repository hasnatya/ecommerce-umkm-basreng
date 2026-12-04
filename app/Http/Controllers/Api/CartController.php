<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/cart
     * Lihat isi keranjang user yang sedang login
     */
    public function index(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->load(['items.product']);

        $data = [
            'cart_id' => $cart->id,
            'items'   => $cart->items->map(fn($item) => [
                'cart_item_id' => $item->id,
                'product'      => $item->product,
                'qty'          => $item->qty,
                'harga_satuan' => $item->harga_satuan,
                'harga_total'  => $item->harga_total,
            ]),
            'total_harga' => $cart->items->sum('harga_total'),
        ];

        return $this->successResponse('Keranjang berhasil diambil', $data);
    }

    /**
     * POST /api/cart/items
     * Tambah produk ke keranjang
     */
    public function addItem(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stok < $validated['qty']) {
            return $this->errorResponse('Stok produk tidak mencukupi', null, 422);
        }

        $cart = $this->getOrCreateCart($request);

        DB::transaction(function () use ($cart, $product, $validated) {
            $existingItem = $cart->items()->where('product_id', $product->id)->first();

            if ($existingItem) {
                // Jika sudah ada, update qty
                $newQty   = $existingItem->qty + $validated['qty'];
                $newTotal = $product->harga * $newQty;

                $existingItem->update([
                    'qty'          => $newQty,
                    'harga_satuan' => $product->harga,
                    'harga_total'  => $newTotal,
                ]);
            } else {
                // Tambah item baru
                $cart->items()->create([
                    'product_id'   => $product->id,
                    'qty'          => $validated['qty'],
                    'harga_satuan' => $product->harga,
                    'harga_total'  => $product->harga * $validated['qty'],
                ]);
            }
        });

        $cart->load('items.product');

        return $this->successResponse('Produk berhasil ditambahkan ke keranjang', [
            'cart_id'     => $cart->id,
            'items'       => $cart->items,
            'total_harga' => $cart->items->sum('harga_total'),
        ], 201);
    }

    /**
     * PUT /api/cart/items/{cartItemId}
     * Update qty item di keranjang
     */
    public function updateItem(Request $request, int $cartItemId): JsonResponse
    {
        $validated = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart     = $this->getOrCreateCart($request);
        $cartItem = $cart->items()->findOrFail($cartItemId);
        $product  = $cartItem->product;

        if ($product->stok < $validated['qty']) {
            return $this->errorResponse('Stok produk tidak mencukupi', null, 422);
        }

        $cartItem->update([
            'qty'          => $validated['qty'],
            'harga_satuan' => $product->harga,
            'harga_total'  => $product->harga * $validated['qty'],
        ]);

        return $this->successResponse('Item keranjang berhasil diupdate', $cartItem->fresh());
    }

    /**
     * DELETE /api/cart/items/{cartItemId}
     * Hapus satu item dari keranjang
     */
    public function removeItem(Request $request, int $cartItemId): JsonResponse
    {
        $cart     = $this->getOrCreateCart($request);
        $cartItem = $cart->items()->findOrFail($cartItemId);
        $cartItem->delete();

        return $this->successResponse('Item berhasil dihapus dari keranjang');
    }

    /**
     * DELETE /api/cart/clear
     * Kosongkan semua item dari keranjang
     */
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->items()->delete();

        return $this->successResponse('Keranjang berhasil dikosongkan');
    }

    // Helper: ambil atau buat keranjang untuk user
    private function getOrCreateCart(Request $request): Cart
    {
        return Cart::firstOrCreate(['user_id' => $request->user()->id]);
    }
}