<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    // Menampilkan riwayat pendaftaran peserta
    public function index(Request $request)
    {
        $registrations = $request->user()
            ->registrations()
            ->with(['seminar', 'payment'])
            ->latest()
            ->paginate(10);

        return response()->json($registrations);
    }


    // Melakukan pendaftaran seminar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'seminar_id' => 'required|integer|exists:seminars,id',
        ]);

        $registration = DB::transaction(
            function () use ($request, $validated) {

                $seminar = Seminar::whereKey(
                    $validated['seminar_id']
                )->lockForUpdate()
                 ->firstOrFail();

                // Memeriksa status seminar
                abort_if(
                    $seminar->status !== 'open',
                    409,
                    'Pendaftaran seminar telah ditutup.'
                );

                // Memeriksa batas pendaftaran
                abort_if(
                    now()->greaterThan(
                        $seminar->registration_deadline
                    ),
                    409,
                    'Batas pendaftaran telah terlewati.'
                );

                // Memeriksa waktu pelaksanaan seminar
                abort_if(
                    now()->greaterThanOrEqualTo(
                        $seminar->event_date
                    ),
                    409,
                    'Seminar sudah dimulai.'
                );

                // Memeriksa pendaftaran ganda
                $exists = $request->user()
                    ->registrations()
                    ->where('seminar_id', $seminar->id)
                    ->exists();

                abort_if(
                    $exists,
                    409,
                    'Anda sudah pernah mendaftar seminar ini.'
                );

                // Memeriksa kuota seminar
                $approvedCount = $seminar->registrations()
                    ->where('status', 'approved')
                    ->count();

                abort_if(
                    $approvedCount >= $seminar->quota,
                    409,
                    'Kuota seminar sudah penuh.'
                );

                // Menyimpan pendaftaran
                return $request->user()
                    ->registrations()
                    ->create([
                        'seminar_id' => $seminar->id,

                        'registration_code' =>
                            'REG-' . Str::ulid(),

                        'amount_due' => $seminar->price,
                    ]);
            }
        );

        return response()->json([
            'message' => 'Pendaftaran seminar berhasil.',
            'data' => $registration->fresh()->load('seminar'),
        ], 201);
    }


    // Menampilkan detail pendaftaran peserta
    public function show(
        Request $request,
        Registration $registration
    )
    {
        abort_unless(
            $registration->user_id === $request->user()->id,
            404
        );

        $registration->load([
            'seminar',
            'payment',
        ]);

        return response()->json($registration);
    }
}
