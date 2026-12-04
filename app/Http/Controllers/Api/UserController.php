<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/admin/users
     * Daftar semua user (Admin only)
     */
    public function index(Request $request): JsonResponse|View
    {
        $users = User::with('addresses')->paginate(15);

        if ($request->wantsJson()) {
            return $this->successResponse('Daftar user berhasil diambil', $users);
        }

        return view('admin.user', compact('users'));
    }

    /**
     * GET /api/admin/users/{id}
     */
    public function show(int $id): JsonResponse
    {
        $user = User::with('addresses')->findOrFail($id);

        return $this->successResponse('Detail user berhasil diambil', $user);
    }

    /**
     * POST /api/admin/users
     * Buat user baru (Admin only)
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'username'      => 'required|string|max:50|unique:users,username',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8',
            'nama_lengkap'  => 'required|string|max:100',
            'nomor_telepon' => 'nullable|string|max:20',
            'role'          => 'nullable|in:admin,user',
        ]);

        $user = User::create([
            'username'      => $validated['username'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'nama_lengkap'  => $validated['nama_lengkap'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'role'          => $validated['role'] ?? 'user',
        ]);

        $user->cart()->create();

        if ($request->wantsJson()) {
            return $this->successResponse('User berhasil dibuat', $user, 201);
        }

        return redirect('/admin/user');
    }

    /**
     * PUT /api/admin/users/{id}
     */
    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username'      => 'sometimes|string|max:50|unique:users,username,' . $id,
            'email'         => 'sometimes|email|unique:users,email,' . $id,
            'password'      => 'sometimes|string|min:8',
            'nama_lengkap'  => 'sometimes|string|max:100',
            'nomor_telepon' => 'nullable|string|max:20',
            'role'          => 'sometimes|in:admin,user',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);
        if ($request->wantsJson()) {
            return $this->successResponse('User berhasil dipudate', $user, 201);
        }

        return redirect('/admin/user');
    }

    /**
     * DELETE /api/admin/users/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = User::findOrFail($id);

        // Jangan izinkan admin hapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return $this->errorResponse('Tidak dapat menghapus akun sendiri', null, 403);
        }

        $user->delete();
        if ($request->wantsJson()) {
            return $this->successResponse('User berhasil dihapus');
        }

        return redirect('/admin/user');
    }
}
