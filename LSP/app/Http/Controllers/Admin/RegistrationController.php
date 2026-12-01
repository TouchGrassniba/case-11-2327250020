<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // ==================================================
    // 1. MENAMPILKAN DAFTAR PENDAFTARAN
    // ==================================================

    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // ==================================================
    // 2. MENAMPILKAN MODAL DETAIL PENDAFTARAN
    // ==================================================

    public function show(
        Request $request,
        Registration $registration
    ) {
        $registration->load([
            'user:id,name,email,phone,institution,status',
            'seminar',
            'payment',
        ]);

        $registration->seminar->loadCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ]);

        if ($request->expectsJson()) {
            return response()->json($registration);
        }

        return $this->renderPage(
            $request,
            $registration
        );
    }


    // ==================================================
    // 3. VERIFIKASI PENDAFTARAN
    // ==================================================

    public function verify(
        Request $request,
        Registration $registration
    ) {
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

            'status.required' =>
                'Status verifikasi wajib dipilih.',

            'status.in' =>
                'Status verifikasi tidak valid.',

            'rejection_reason.required_if' =>
                'Alasan penolakan wajib diisi.',

            'rejection_reason.max' =>
                'Alasan penolakan maksimal 1000 karakter.',

        ]);

        $error = DB::transaction(
            function () use ($registration, $validated) {

                // Mengunci seminar untuk mencegah kelebihan kuota
                $seminar = Seminar::whereKey(
                    $registration->seminar_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengunci pendaftaran
                $lockedRegistration = Registration::whereKey(
                    $registration->id
                )
                    ->where('seminar_id', $seminar->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mencegah verifikasi ganda
                if ($lockedRegistration->status !== 'pending') {

                    return 'Pendaftaran ini sudah diverifikasi sebelumnya.';

                }

                // Validasi khusus persetujuan
                if ($validated['status'] === 'approved') {

                    // Seminar tidak boleh sudah dimulai
                    if ($seminar->event_date->lessThanOrEqualTo(now())) {

                        return 'Pendaftaran tidak dapat disetujui karena seminar telah dimulai atau berakhir.';

                    }

                    // Menghitung kuota yang telah digunakan
                    $approvedCount = Registration::where(
                        'seminar_id',
                        $seminar->id
                    )
                        ->where('status', 'approved')
                        ->count();

                    if ($approvedCount >= $seminar->quota) {

                        return 'Pendaftaran tidak dapat disetujui karena kuota seminar telah penuh.';

                    }

                }

                // Menyimpan hasil verifikasi
                $lockedRegistration->status =
                    $validated['status'];

                $lockedRegistration->rejection_reason =
                    $validated['status'] === 'rejected'
                        ? $validated['rejection_reason']
                        : null;

                $lockedRegistration->save();

                // Tutup otomatis setelah persetujuan terakhir memenuhi kuota.
                if ($validated['status'] === 'approved') {

                    $approvedCount = Registration::where(
                        'seminar_id',
                        $seminar->id
                    )
                        ->where('status', 'approved')
                        ->count();

                    if ($approvedCount >= $seminar->quota) {

                        $seminar->status = 'closed';
                        $seminar->save();

                    }

                }

                return null;

            }
        );

        // Menangani kegagalan verifikasi
        if ($error !== null) {

            if ($request->expectsJson()) {

                return response()->json([
                    'message' => $error,
                ], 409);

            }

            return redirect()
                ->route(
                    'admin.registrations.show',
                    $registration
                )
                ->with('error', $error);

        }

        $message = $validated['status'] === 'approved'
            ? 'Pendaftaran seminar berhasil disetujui.'
            : 'Pendaftaran seminar berhasil ditolak.';

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,

                'registration' => $registration->fresh([
                    'seminar',
                    'payment',
                ]),
            ]);

        }

        return redirect()
            ->route(
                'admin.registrations.show',
                $registration
            )
            ->with('success', $message);
    }


    // ==================================================
    // 4. RENDER SINGLE-PAGE REGISTRATION MANAGEMENT
    // ==================================================

    private function renderPage(
        Request $request,
        ?Registration $selectedRegistration = null
    ) {
        $validated = $request->validate([

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                'in:pending,approved,rejected',
            ],

            'seminar_id' => [
                'nullable',
                'integer',
                'exists:seminars,id',
            ],

        ]);

        $search = $validated['search'] ?? null;

        $status = $validated['status'] ?? null;

        $seminarId = $validated['seminar_id'] ?? null;

        $registrations = Registration::query()

            // Mengambil relasi yang dibutuhkan
            ->with([
                'user:id,name,email,phone,institution',
                'seminar',
                'payment',
            ])

            // Pencarian pendaftaran
            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {

                    $keyword = '%' . $search . '%';

                    $query->where(function ($query) use ($keyword) {

                        $query->where(
                            'registration_code',
                            'like',
                            $keyword
                        )

                        ->orWhereHas('user', function ($query) use ($keyword) {

                            $query->where(function ($query) use ($keyword) {

                                $query->where('name', 'like', $keyword)
                                    ->orWhere('email', 'like', $keyword);

                            });

                        })

                        ->orWhereHas('seminar', function ($query) use ($keyword) {

                            $query->where(
                                'title',
                                'like',
                                $keyword
                            );

                        });

                    });

                }
            )

            // Filter status
            ->when($status, function ($query) use ($status) {

                $query->where('status', $status);

            })

            // Filter seminar
            ->when($seminarId, function ($query) use ($seminarId) {

                $query->where('seminar_id', $seminarId);

            })

            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString()
            ->withPath(route('admin.registrations.index'));

        if (
            $selectedRegistration === null
            && $request->expectsJson()
        ) {

            return response()->json($registrations);

        }

        // Daftar seminar untuk filter
        $seminarOptions = Seminar::orderBy('title')
            ->orderBy('id')
            ->pluck('title', 'id');

        return view('admin.registrations.index', compact(
            'registrations',
            'search',
            'status',
            'seminarId',
            'seminarOptions',
            'selectedRegistration'
        ));
    }
}
