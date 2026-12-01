<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return response()->json([
            'message' => 'Halaman registrasi akun'
        ]);
    }

    // Proses registrasi akun peserta
    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email))
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed|max:72',
            'phone' => 'required|string|max:20',
            'institution' => 'nullable|string|max:150',
        ]);

        $user = User::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Registrasi berhasil. Tunggu verifikasi admin.',
                'status' => $user->fresh()->status,
            ], 201);
        }

        return redirect()->route('login')->with(
            'success',
            'Registrasi berhasil. Silakan login untuk melihat status akun.'
        );
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        return response()->json([
            'message' => 'Halaman login'
        ]);
    }

    // Proses autentikasi pengguna
    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email))
        ]);

        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->isAdmin()) {
            $destination = 'admin.dashboard';
        } elseif ($user->isApproved()) {
            $destination = 'peserta.dashboard';
        } else {
            $destination = 'account.status';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Login berhasil.',
                'role' => $user->role,
                'status' => $user->status,
                'redirect' => route($destination),
            ]);
        }

        return redirect()->route($destination);
    }

    // Menampilkan status akun peserta
    public function accountStatus(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'rejection_reason' => $user->rejection_reason,
        ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Logout berhasil.'
            ]);
        }

        return redirect()->route('login')->with(
            'success',
            'Logout berhasil.'
        );
    }
}