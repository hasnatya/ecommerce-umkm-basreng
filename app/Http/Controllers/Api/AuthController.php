<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * POST /api/auth/register
     */
    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'username'      => 'required|string|max:50|unique:users,username',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'nama_lengkap'  => 'required|string|max:100',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'username'      => $validated['username'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'nama_lengkap'  => $validated['nama_lengkap'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'role'          => 'User',
        ]);

        $user->cart()->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        if ($request->wantsJson()) {
            return $this->successResponse('Registrasi berhasil', [
                'user'  => $user->only(['id', 'username', 'email', 'nama_lengkap', 'nomor_telepon', 'role']),
                'token' => $token,
            ], 201);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->nama_lengkap);
    }

    /**
     * POST /api/auth/login
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::query()->where('username', $validated['username'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            if ($request->wantsJson()) {
                return $this->errorResponse('Username atau password salah', null, 401);
            }
            return back()->withErrors(['login' => 'Username atau password salah'])->withInput();
        }

        // ── API / JSON request → token only, STOP di sini ──────────────────
        if ($request->wantsJson()) {
            $user->tokens()->delete();
            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->successResponse('Login berhasil', [
                'user'  => $user->only(['id', 'username', 'email', 'nama_lengkap', 'nomor_telepon', 'role']),
                'token' => $token,
            ]);
        }

        // ── Web / form request → Auth::attempt() + session ─────────────────
        if (Auth::attempt(['username' => $validated['username'], 'password' => $validated['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            

            $user = Auth::user();

            if (strtolower($user->role) === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors(['login' => 'Login gagal, silakan coba lagi']);
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            $request->user()?->currentAccessToken()?->delete();
            return $this->successResponse('Logout berhasil');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout');
    }

    /**
     * GET /api/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('addresses');

        return $this->successResponse('Data profil berhasil diambil', $user);
    }
}
