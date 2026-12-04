<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/transactions
     * User: lihat transaksi milik sendiri
     */
    public function index(Request $request): JsonResponse
    {
        $transactions = Transaction::with(['items.product', 'user'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        $transactions->getCollection()->transform(fn($t) => $this->formatTransaction($t));

        return $this->successResponse('Daftar transaksi berhasil diambil', $transactions);
    }

    /**
     * GET /api/transactions/{id}
     * Detail transaksi milik sendiri
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $transaction = Transaction::with(['items.product', 'user'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return $this->successResponse('Detail transaksi berhasil diambil',
            $this->formatTransaction($transaction)
        );
    }

    /**
     * POST /api/transactions/checkout
     * Checkout dari keranjang
     */
    public function checkoutFromCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id'    => 'required|integer|exists:user_addresses,id',
            'courier'       => 'required|string',
            'layanan_kurir' => 'required|string',
            'biaya_ongkir'  => 'required|numeric|min:0',
        ]);

        $user    = $request->user();
        $address = $user->addresses()->findOrFail($validated['address_id']);

        $cart = Cart::query()
            ->where('user_id', $user->id)
            ->with('items.product')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return $this->errorResponse('Keranjang kosong', null, 422);
        }

        // Validasi stok semua produk sebelum mulai transaksi
        foreach ($cart->items as $item) {
            if ($item->product->stok < $item->qty) {
                return $this->errorResponse(
                    "Stok produk '{$item->product->nama_barang}' tidak mencukupi",
                    null, 422
                );
            }
        }

        $transaction = DB::transaction(function () use ($user, $cart, $address, $validated) {
            $jumlahHarga = $cart->items->sum('harga_total');
            $biayaOngkir = $validated['biaya_ongkir'];
            $totalHarga  = $jumlahHarga + $biayaOngkir;

            $transaction = Transaction::create([
                'kode_transaksi'         => 'TRX-' . strtoupper(Str::random(10)),
                'user_id'                => $user->id,
                'address_id'             => $address->id,

                // Snapshot alamat saat transaksi dibuat
                // (agar tidak berubah jika user edit alamat di kemudian hari)
                'alamat_pengiriman'      => $address->alamat,
                'provinsi_pengiriman'    => $address->provinsi,
                'kabupaten_pengiriman'   => $address->kabupaten,
                'kecamatan_pengiriman'   => $address->kecamatan,
                'kelurahan_pengiriman'   => $address->kelurahan,
                'kode_pos_pengiriman'    => $address->kode_pos,
                'district_id_pengiriman' => $address->district_id, 

                'jumlah_harga'  => $jumlahHarga,
                'biaya_ongkir'  => $biayaOngkir,
                'total_harga'   => $totalHarga,
                'kurir'         => $validated['courier'],
                'layanan_kurir' => $validated['layanan_kurir'],
                'status'        => 'pending',
            ]);

            // Salin item keranjang ke transaction_items & kurangi stok
            foreach ($cart->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item->product_id,
                    'qty'            => $item->qty,
                    'harga_satuan'   => $item->harga_satuan,
                    'harga_total'    => $item->harga_total,
                ]);

                $item->product->decrement('stok', $item->qty);
            }

            // Kosongkan keranjang setelah checkout berhasil
            $cart->items()->delete();

            return $transaction;
        });

        $transaction->load(['items.product', 'user']);

        return $this->successResponse(
            'Checkout berhasil',
            $this->formatTransaction($transaction),
            201
        );
    }

    /**
     * POST /api/transactions
     * Buat transaksi langsung (tanpa keranjang)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id'         => 'required|integer|exists:user_addresses,id',
            'courier'            => 'required|string',
            'layanan_kurir'      => 'required|string',
            'biaya_ongkir'       => 'required|numeric|min:0',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        $user    = $request->user();
        $address = $user->addresses()->findOrFail($validated['address_id']);

        try {
            $transaction = DB::transaction(function () use ($user, $address, $validated) {
                $jumlahHarga = 0;
                $itemsData   = [];

                foreach ($validated['items'] as $itemInput) {
                    $product = Product::query()
                    ->where('is_active', true)
                    ->findOrFail($itemInput['product_id']);

                    if ($product->stok < $itemInput['qty']) {
                        throw new \Exception(
                            "Stok produk '{$product->nama_barang}' tidak mencukupi"
                        );
                    }

                    $hargaTotal   = $product->harga * $itemInput['qty'];
                    $jumlahHarga += $hargaTotal;

                    $itemsData[] = [
                        'product'      => $product,
                        'qty'          => $itemInput['qty'],
                        'harga_satuan' => $product->harga,
                        'harga_total'  => $hargaTotal,
                    ];
                }

                $biayaOngkir = $validated['biaya_ongkir'];
                $totalHarga  = $jumlahHarga + $biayaOngkir;

                $transaction = Transaction::create([
                    'kode_transaksi'         => 'TRX-' . strtoupper(Str::random(10)),
                    'user_id'                => $user->id,
                    'address_id'             => $address->id,

                    // Snapshot alamat
                    'alamat_pengiriman'      => $address->alamat,
                    'provinsi_pengiriman'    => $address->provinsi,
                    'kabupaten_pengiriman'   => $address->kabupaten,
                    'kecamatan_pengiriman'   => $address->kecamatan,
                    'kelurahan_pengiriman'   => $address->kelurahan,
                    'kode_pos_pengiriman'    => $address->kode_pos,
                    'district_id_pengiriman' => $address->district_id,

                    'jumlah_harga'  => $jumlahHarga,
                    'biaya_ongkir'  => $biayaOngkir,
                    'total_harga'   => $totalHarga,
                    'kurir'         => $validated['courier'],
                    'layanan_kurir' => $validated['layanan_kurir'],
                    'status'        => 'pending',
                ]);

                foreach ($itemsData as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $item['product']->id,
                        'qty'            => $item['qty'],
                        'harga_satuan'   => $item['harga_satuan'],
                        'harga_total'    => $item['harga_total'],
                    ]);

                    $item['product']->decrement('stok', $item['qty']);
                }

                return $transaction;
            });
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 422);
        }

        $transaction->load(['items.product', 'user']);

        return $this->successResponse(
            'Transaksi berhasil dibuat',
            $this->formatTransaction($transaction),
            201
        );
    }

    // ─── Admin endpoints ───────────────────────────────────────────────────────

    /**
     * GET /api/admin/transactions
     */
    public function adminIndex(Request $request): JsonResponse|View
    {
        $statusCounts = Transaction::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $query = Transaction::with(['items.product', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->orderByDesc('created_at')->paginate(15);
        $transactions->getCollection()->transform(fn($t) => $this->formatTransaction($t));

        if ($request->wantsJson()) {
            return $this->successResponse('User berhasil dibuat', $transactions);
        }

        return view('admin.order', compact('transactions', 'statusCounts'));
    }

    /**
     * GET /api/admin/transactions/{id}
     */
    public function adminShow(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);

        if ($request->wantsJson()) {
            return $this->successResponse('Detail transaksi berhasil diambil',
                $this->formatTransaction($transaction));
        }

        return redirect('/admin/transactions');
    }

    /**
     * PATCH /api/admin/transactions/{id}/status
     */
    public function updateStatus(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,delivered,cancelled',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $validated['status']]);

        if ($request->wantsJson()) {
            return $this->successResponse(
                'Status transaksi berhasil diupdate',
                $this->formatTransaction($transaction->fresh(['items.product', 'user']))
            );
        }

        return redirect('/admin/transactions');

    }

    /**
     * DELETE /api/admin/transactions/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        if ($request->wantsJson()) {
            return $this->successResponse('Transaksi berhasil dihapus');
        }

        return redirect('/admin/transactions');
    }

    // ─── Helper ────────────────────────────────────────────────────────────────

    private function formatTransaction(Transaction $t): array
    {
        return [
            'id'             => $t->id,
            'kode_transaksi' => $t->kode_transaksi,
            'status'         => $t->status,

            // Info user
            'username'       => $t->user->username,
            'email'          => $t->user->email,
            'nomor_telepon'  => $t->user->nomor_telepon,

            // Snapshot alamat pengiriman lengkap
            'alamat_pengiriman'      => $t->alamat_pengiriman,
            'provinsi_pengiriman'    => $t->provinsi_pengiriman,
            'kabupaten_pengiriman'   => $t->kabupaten_pengiriman,
            'kecamatan_pengiriman'   => $t->kecamatan_pengiriman,
            'kelurahan_pengiriman'   => $t->kelurahan_pengiriman,
            'kode_pos_pengiriman'    => $t->kode_pos_pengiriman,
            'district_id_pengiriman' => $t->district_id_pengiriman,

            // Info pengiriman
            'kurir'         => $t->kurir,
            'layanan_kurir' => $t->layanan_kurir,

            // Rincian harga
            'jumlah_harga' => $t->jumlah_harga,
            'biaya_ongkir' => $t->biaya_ongkir,
            'total_harga'  => $t->total_harga,

            // Item produk
            'items' => $t->items->map(fn($item) => [
                'product_id'   => $item->product_id,
                'nama_barang'  => $item->product->nama_barang,
                'ukuran'       => $item->product->ukuran,
                'varian'       => $item->product->varian,
                'foto_url'     => $item->product->foto_url,
                'qty'          => $item->qty,
                'harga_satuan' => $item->harga_satuan,
                'harga_total'  => $item->harga_total,
            ]),

            'created_at' => $t->created_at,
            'updated_at' => $t->updated_at,
        ];
    }
}