<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar peserta
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $users = User::where('role', 'peserta')
            ->select([
                'id',
                'name',
                'email',
                'phone',
                'institution',
                'status',
                'rejection_reason',
                'created_at',
            ])
            ->when(
                $validated['status'] ?? null,
                function ($query, $status) {
                    $query->where('status', $status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json($users);
    }

    // Menampilkan detail akun peserta
    public function show(User $user)
    {
        abort_unless($user->isPeserta(), 404);

        return response()->json(
            $user->only([
                'id',
                'name',
                'email',
                'phone',
                'institution',
                'status',
                'rejection_reason',
                'created_at',
                'updated_at',
            ])
        );
    }

    // Melakukan verifikasi akun peserta
    public function verify(Request $request, User $user)
    {
        abort_unless($user->isPeserta(), 404);

        if ($user->status !== 'pending') {
            abort(409, 'Akun ini sudah diverifikasi.');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $updated = User::whereKey($user->id)
            ->where('role', 'peserta')
            ->where('status', 'pending')
            ->update([
                'status' => $validated['status'],
                'rejection_reason' =>
                    $validated['status'] === 'rejected'
                        ? $validated['rejection_reason']
                        : null,
            ]);

        if (!$updated) {
            abort(409, 'Akun ini sudah diverifikasi.');
        }

        $message = $validated['status'] === 'approved'
            ? 'Akun peserta berhasil diterima.'
            : 'Akun peserta berhasil ditolak.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'data' => $user->fresh()->only([
                    'id',
                    'name',
                    'status',
                    'rejection_reason',
                ]),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }
}