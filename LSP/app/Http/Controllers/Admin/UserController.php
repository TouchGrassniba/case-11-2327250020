<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan seluruh akun peserta
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
        ]);

        $search = $validated['search'] ?? null;
        $status = $validated['status'] ?? null;

        $users = User::query()
            ->where('role', 'peserta')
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
            ->when($search, function ($query) use ($search) {

                $query->where(function ($query) use ($search) {

                    $query->where(
                        'name', 'like', '%' . $search . '%'
                    )
                    ->orWhere(
                        'email', 'like', '%' . $search . '%'
                    )
                    ->orWhere(
                        'institution', 'like', '%' . $search . '%'
                    );

                });

            })
            ->when($status, function ($query) use ($status) {

                $query->where('status', $status);

            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($users);
        }

        return view('admin.users.index', compact(
            'users',
            'search',
            'status'
        ));
    }


    // Menampilkan detail akun peserta
    public function show(Request $request, User $user)
    {
        abort_unless($user->isPeserta(), 404);

        if ($request->expectsJson()) {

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
                ])
            );

        }

        return view('admin.users.show', compact('user'));
    }


    // Melakukan verifikasi akun peserta
    public function verify(Request $request, User $user)
    {
        abort_unless($user->isPeserta(), 404);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:approved,rejected',
            ],

            'rejection_reason' => [
                'nullable',
                'required_if:status,rejected',
                'string',
                'max:1000',
            ],
        ], [
            'rejection_reason.required_if' =>
                'Alasan penolakan wajib diisi.',

            'rejection_reason.max' =>
                'Alasan penolakan maksimal 1000 karakter.',
        ]);

        // Conditional update untuk mencegah verifikasi ganda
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

            $message = 'Akun ini sudah diverifikasi sebelumnya.';

            if ($request->expectsJson()) {

                return response()->json([
                    'message' => $message,
                ], 409);

            }

            return redirect()
                ->route('admin.users.show', $user)
                ->with('error', $message);
        }

        $message = $validated['status'] === 'approved'
            ? 'Akun peserta berhasil disetujui.'
            : 'Akun peserta berhasil ditolak.';

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,
                'data' => $user->fresh()->only([
                    'id',
                    'name',
                    'email',
                    'status',
                    'rejection_reason',
                ]),
            ]);

        }

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', $message);
    }
}
