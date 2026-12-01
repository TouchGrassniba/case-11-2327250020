<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // Menampilkan seluruh pendaftaran seminar
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' =>
                'nullable|in:pending,approved,rejected',

            'seminar_id' =>
                'nullable|integer|exists:seminars,id',
        ]);

        $registrations = Registration::with([
            'user:id,name,email,phone,institution',
            'seminar',
            'payment',
        ])->when(
            $validated['status'] ?? null,

            fn ($query, $status) =>
                $query->where('status', $status)

        )->when(
            $validated['seminar_id'] ?? null,

            fn ($query, $seminarId) =>
                $query->where('seminar_id', $seminarId)

        )->latest()
         ->paginate(10)
         ->withQueryString();

        return response()->json($registrations);
    }


    // Menampilkan detail pendaftaran seminar
    public function show(Registration $registration)
    {
        $registration->load([
            'user:id,name,email,phone,institution',
            'seminar',
            'payment',
        ]);

        return response()->json($registration);
    }


    // Melakukan verifikasi pendaftaran seminar
    public function verify(
        Request $request,
        Registration $registration
    )
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',

            'rejection_reason' =>
                'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $updated = DB::transaction(
            function () use ($registration, $validated) {

                // Mengunci data seminar
                $seminar = Seminar::whereKey(
                    $registration->seminar_id
                )->lockForUpdate()
                 ->firstOrFail();

                // Mengunci data pendaftaran
                $locked = Registration::whereKey(
                    $registration->id
                )->lockForUpdate()
                 ->firstOrFail();

                // Memastikan pendaftaran belum diverifikasi
                abort_if(
                    $locked->status !== 'pending',
                    409,
                    'Pendaftaran sudah diverifikasi.'
                );

                // Pemeriksaan tambahan jika diterima
                if ($validated['status'] === 'approved') {

                    abort_if(
                        now()->greaterThanOrEqualTo(
                            $seminar->event_date
                        ),
                        409,
                        'Seminar sudah dimulai.'
                    );

                    $approvedCount = $seminar
                        ->registrations()
                        ->where('status', 'approved')
                        ->count();

                    abort_if(
                        $approvedCount >= $seminar->quota,
                        409,
                        'Kuota seminar sudah penuh.'
                    );
                }

                // Memperbarui status pendaftaran
                $locked->status = $validated['status'];

                $locked->rejection_reason =
                    $validated['status'] === 'rejected'
                        ? $validated['rejection_reason']
                        : null;

                $locked->save();

                return $locked;
            }
        );

        $message = $updated->status === 'approved'
            ? 'Pendaftaran seminar berhasil diterima.'
            : 'Pendaftaran seminar berhasil ditolak.';

        return response()->json([
            'message' => $message,

            'data' => $updated->load([
                'user:id,name,email',
                'seminar',
            ]),
        ]);
    }
}
