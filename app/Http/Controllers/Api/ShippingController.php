<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BinderbyteService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    use ApiResponse;

    public function __construct(private BinderbyteService $binderbyte) {}

    // GET /api/shipping/provinsi
    public function getProvinsi(): JsonResponse
    {
        try {
            return $this->successResponse('Daftar provinsi', $this->binderbyte->getProvinsi());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }

    // GET /api/shipping/kabupaten/{idProvinsi}
    public function getKabupaten(string $idProvinsi): JsonResponse
    {
        try {
            return $this->successResponse('Daftar kabupaten', $this->binderbyte->getKabupaten($idProvinsi));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }

    // GET /api/shipping/kecamatan/{idKabupaten}
    public function getKecamatan(string $idKabupaten): JsonResponse
    {
        try {
            return $this->successResponse('Daftar kecamatan', $this->binderbyte->getKecamatan($idKabupaten));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }

    // GET /api/shipping/kelurahan/{idKecamatan}
    public function getKelurahan(string $idKecamatan): JsonResponse
    {
        try {
            return $this->successResponse('Daftar kelurahan', $this->binderbyte->getKelurahan($idKecamatan));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }

    // POST /api/shipping/cost
    public function checkCost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'courier'     => 'required|string',
            'origin'      => 'required|string', // district_id toko
            'destination' => 'required|string', // district_id dari user_addresses
            'weight'      => 'required|integer|min:1',
        ]);

        try {
            return $this->successResponse('Data ongkir',
                $this->binderbyte->cekOngkir(
                    $validated['courier'],
                    $validated['origin'],
                    $validated['destination'],
                    $validated['weight'],
                )
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }
}