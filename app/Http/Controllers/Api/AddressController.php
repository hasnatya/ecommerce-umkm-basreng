<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/user/addresses
     * Daftar alamat milik user yang login
     */
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses()->get();

        return $this->successResponse('Daftar alamat berhasil diambil', $addresses);
    }

    /**
     * POST /api/user/addresses
     * Tambah alamat baru
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label'      => 'nullable|string|max:50',
            'alamat'     => 'required|string',
            'provinsi'   => 'required|string|max:100',
            'kabupaten'  => 'required|string|max:100',
            'kecamatan'  => 'required|string|max:100',
            'kelurahan'  => 'required|string|max:100',
            'district_id' => 'required|string|max:50',
            'is_default' => 'nullable|boolean',
        ]);

        // Jika is_default = true, hapus default dari alamat lain
        if (! empty($validated['is_default'])) {
            $request->user()->addresses()->update(['is_default' => false]);
        }

        // Jika ini alamat pertama, jadikan default
        if ($request->user()->addresses()->count() === 0) {
            $validated['is_default'] = true;
        }

        $address = $request->user()->addresses()->create($validated);

        return $this->successResponse('Alamat berhasil ditambahkan', $address, 201);
    }

    /**
     * GET /api/user/addresses/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $address = $request->user()->addresses()->findOrFail($id);

        return $this->successResponse('Detail alamat berhasil diambil', $address);
    }

    /**
     * PUT /api/user/addresses/{id}
     * Update alamat
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $address = $request->user()->addresses()->findOrFail($id);

        $validated = $request->validate([
            'label'      => 'nullable|string|max:50',
            'alamat'     => 'sometimes|string',
            'provinsi'   => 'sometimes|string|max:100',
            'kabupaten'  => 'sometimes|string|max:100',
            'kecamatan'  => 'sometimes|string|max:100',
            'kelurahan'  => 'sometimes|string|max:100',
            'district_id' => 'sometimes|string|max:50',
            'is_default' => 'nullable|boolean',
        ]);

        // Jika set jadi default, reset default yang lain
        if (! empty($validated['is_default'])) {
            $request->user()->addresses()->where('id', '!=', $id)->update(['is_default' => false]);
        }

        $address->update($validated);

        return $this->successResponse('Alamat berhasil diupdate', $address);
    }

    /**
     * DELETE /api/user/addresses/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $address = $request->user()->addresses()->findOrFail($id);

        // Jika alamat yang dihapus adalah default, set alamat lain jadi default
        if ($address->is_default) {
            $other = $request->user()->addresses()->where('id', '!=', $id)->first();
            if ($other) {
                $other->update(['is_default' => true]);
            }
        }

        $address->delete();

        return $this->successResponse('Alamat berhasil dihapus');
    }

    /**
     * PATCH /api/user/addresses/{id}/set-default
     * Jadikan alamat sebagai default
     */
    public function setDefault(Request $request, int $id): JsonResponse
    {
        $address = $request->user()->addresses()->findOrFail($id);

        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return $this->successResponse('Alamat default berhasil diubah', $address);
    }
}