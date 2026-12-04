<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * POST /api/transactions/{id}/pay
     * Buat Snap Token untuk transaksi
     */
    public function createSnapToken(Request $request, int $id): JsonResponse
    {
        $transaction = Transaction::with(['items.product', 'user'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($transaction->status !== 'pending') {
            return $this->errorResponse(
                'Transaksi ini tidak dapat dibayar (status: ' . $transaction->status . ')',
                null, 422
            );
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $transaction->kode_transaksi,
                'gross_amount' => (int) $transaction->total_harga,
            ],
            'customer_details' => [
                'first_name' => $transaction->user->username,
                'email'      => $transaction->user->email,
                'phone'      => $transaction->user->nomor_telepon ?? '',
            ],
            'item_details' => $this->buildItemDetails($transaction),
            'callbacks' => [
                'finish' => url("/orders/{$transaction->id}?success=paid"),
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $this->successResponse('Snap token berhasil dibuat', [
                'snap_token'  => $snapToken,
                'snap_url'    => config('services.midtrans.is_production')
                    ? "https://app.midtrans.com/snap/v2/vtweb/{$snapToken}"
                    : "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}",
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal membuat token pembayaran: ' . $e->getMessage(), null, 500);
        }
    }

    /**
     * POST /api/payment/notification
     * Webhook dari Midtrans — tidak perlu auth
     */
    public function handleNotification(Request $request): JsonResponse
    {
        try {
            $notif = new Notification();

            $orderId           = $notif->order_id;           // = kode_transaksi
            $transactionStatus = $notif->transaction_status;
            $fraudStatus       = $notif->fraud_status;
            $signatureKey      = $notif->signature_key;

            // Verifikasi signature
            $expectedSignature = hash('sha512',
                $orderId .
                $notif->status_code .
                $notif->gross_amount .
                config('services.midtrans.server_key')
            );

            if ($signatureKey !== $expectedSignature) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            $transaction = Transaction::query()->where('kode_transaksi', $orderId)->first();
            if (!$transaction) {
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            // Map status Midtrans → status aplikasi
            $newStatus = $this->mapStatus($transactionStatus, $fraudStatus);
            if ($newStatus && $transaction->status !== $newStatus) {
                $transaction->status = $newStatus;
                $transaction->save();
            }

            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function buildItemDetails(Transaction $transaction): array
    {
        $items = $transaction->items->map(fn($item) => [
            'id'       => (string) $item->product_id,
            'price'    => (int) $item->harga_satuan,
            'quantity' => $item->qty,
            'name'     => mb_substr($item->product->nama_barang ?? 'Produk', 0, 50),
        ])->toArray();

        // Tambahkan ongkir sebagai item tersendiri
        if ($transaction->biaya_ongkir > 0) {
            $items[] = [
                'id'       => 'ONGKIR',
                'price'    => (int) $transaction->biaya_ongkir,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim (' . strtoupper($transaction->kurir) . ' ' . $transaction->layanan_kurir . ')',
            ];
        }

        return $items;
    }

    private function mapStatus(string $transactionStatus, ?string $fraudStatus): ?string
    {
        return match (true) {
            // Pembayaran berhasil
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'paid',
            $transactionStatus === 'settlement'                            => 'paid',

            // Dibatalkan / ditolak / kedaluwarsa
            in_array($transactionStatus, ['cancel', 'deny', 'expire'])    => 'cancelled',

            // Masih menunggu (tidak perlu update)
            $transactionStatus === 'pending'                               => null,

            default                                                        => null,
        };
    }
}