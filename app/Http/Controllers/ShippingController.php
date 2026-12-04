<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\BinderbyteService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    use ApiResponse;

    public function __construct(private BinderbyteService $binderbyte) {}

    /**
     * POST /api/shipping/cost
     * Hitung ongkir sebelum checkout
     */
    public function checkCost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'courier'     => 'required|string',      // ex: jne, pos, tiki
            'origin'      => 'required|string',      // kode kota asal (Binderbyte)
            'destination' => 'required|string',      // kode kota tujuan (Binderbyte)
            'weight'      => 'required|integer|min:1', // gram
        ]);

        try {
            $result = $this->binderbyte->cekOngkir(
                $validated['courier'],
                $validated['origin'],
                $validated['destination'],
                $validated['weight'],
            );

            return $this->successResponse('Data ongkir berhasil diambil', $result);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }

    /**
     * GET /api/shipping/provinsi
     */
    public function getProvinsi(): JsonResponse
    {
        try {
            $result = $this->binderbyte->getProvinsi();

            return $this->successResponse('Daftar provinsi berhasil diambil', $result);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }
}