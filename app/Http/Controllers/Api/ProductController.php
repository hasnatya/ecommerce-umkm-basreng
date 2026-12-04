<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/products
     * Publik - semua user bisa lihat daftar produk
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()->where('is_active', true);

        // Filter berdasarkan varian, ukuran
        if ($request->filled('varian')) {
            $query->where('varian', 'like', '%' . $request->varian . '%');
        }
        if ($request->filled('ukuran')) {
            $query->where('ukuran', $request->ukuran);
        }
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(15);

        return $this->successResponse('Daftar produk berhasil diambil', $products);
    }

    /**
     * GET /api/products/{id}
     * Publik
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::query()->where('is_active', true)->findOrFail($id);

        return $this->successResponse('Detail produk berhasil diambil', $product);
    }

    /**
     * POST /api/admin/products
     * Admin only
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:150',
            'ukuran'      => 'required|string|max:50',
            'varian'      => 'required|string|max:50',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'nullable|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('products', 'public');
        }
        $product = Product::create($validated);

        if ($request->wantsJson()) {
            return $this->successResponse('Produk berhasil dibuat', $product, 201);
        }

        return redirect('/admin/product');
    }

    /**
     * PUT /api/admin/products/{id}
     * Admin only
     */
    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'sometimes|string|max:150',
            'ukuran'      => 'sometimes|string|max:50',
            'varian'      => 'sometimes|string|max:50',
            'harga'       => 'sometimes|numeric|min:0',
            'stok'        => 'sometimes|integer|min:0',
            'deskripsi'   => 'sometimes|nullable|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'sometimes|boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->foto);
            }
            $validated['foto'] = $request->file('foto')->store('products', 'public');
        }

        $product->update($validated);

        if ($request->wantsJson()) {
            return $this->successResponse('Produk berhasil diupdate', $product, 201);
        }

        return redirect('/admin/product');
    }

    /**
     * DELETE /api/admin/products/{id}
     * Admin only - soft delete
     */
    public function destroy(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail($id);
        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }
        $product->delete();

        if ($request->wantsJson()) {
            return $this->successResponse('Produk berhasil dihapus', $product, 201);
        }

        return redirect('/admin/product');
    }

    /**
     * GET /api/admin/products
     * Admin - lihat semua produk termasuk non-aktif
     */
    public function adminIndex(Request $request): JsonResponse | View
    {
        $query = Product::withTrashed();

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(15);

        if ($request->wantsJson()) {
            return $this->successResponse('Daftar produk (admin) berhasil diambil', $products);
        }

        $editProduct = null;

        if ($request->filled('edit')) {
            $editProduct = Product::withTrashed()->find($request->edit);
        }
        $products = $query->get();

        return view('admin.product', compact('products', 'editProduct'));
    }

    public function userIndex(Request $request)
    {
        $query = Product::withTrashed();

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(20);
        return view('user.shop', compact('products'));
    }
}
