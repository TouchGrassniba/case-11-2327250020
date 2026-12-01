<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan seluruh pembayaran
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' =>
                'nullable|in:pending,approved,rejected',

            'seminar_id' =>
                'nullable|integer|exists:seminars,id',
        ]);

        $payments = Payment::with([
            'registration.user:id,name,email,phone',
            'registration.seminar',
        ])->when(
            $validated['status'] ?? null,

            fn ($query, $status) =>
                $query->where('status', $status)

        )->when(
            $validated['seminar_id'] ?? null,

            fn ($query, $seminarId) =>
                $query->whereHas(
                    'registration',

                    fn ($registration) =>
                        $registration->where(
                            'seminar_id',
                            $seminarId
                        )
                )

        )->latest()
         ->paginate(10)
         ->withQueryString();

        return response()->json($payments);
    }


    // Menampilkan detail pembayaran
    public function show(Payment $payment)
    {
        $payment->load([
            'registration.user:id,name,email,phone,institution',
            'registration.seminar',
        ]);

        return response()->json($payment);
    }


    // Mengunduh bukti pembayaran peserta
    public function proof(Payment $payment)
    {
        abort_unless(
            Storage::disk('local')->exists(
                $payment->payment_proof
            ),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        return Storage::disk('local')
            ->download($payment->payment_proof);
    }


    // Melakukan verifikasi pembayaran
    public function verify(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',

            'rejection_reason' =>
                'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $updated = DB::transaction(
            function () use ($payment, $validated) {

                // Mengunci data pendaftaran
                $registration = Registration::whereKey(
                    $payment->registration_id
                )->lockForUpdate()
                 ->firstOrFail();

                // Mengunci data pembayaran
                $locked = Payment::whereKey(
                    $payment->id
                )->lockForUpdate()
                 ->firstOrFail();

                // Memastikan pembayaran belum diverifikasi
                abort_if(
                    $locked->status !== 'pending',
                    409,
                    'Pembayaran sudah diverifikasi.'
                );

                // Pemeriksaan tambahan jika pembayaran diterima
                if ($validated['status'] === 'approved') {

                    abort_if(
                        $registration->status !== 'approved',
                        409,
                        'Pendaftaran seminar belum disetujui.'
                    );

                    abort_if(
                        $locked->amount !== $registration->amount_due,
                        409,
                        'Nominal pembayaran tidak sesuai tagihan.'
                    );

                    abort_unless(
                        Storage::disk('local')->exists(
                            $locked->payment_proof
                        ),
                        409,
                        'Bukti pembayaran tidak ditemukan.'
                    );
                }

                // Memperbarui status pembayaran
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
            ? 'Pembayaran berhasil diterima.'
            : 'Pembayaran berhasil ditolak.';

        return response()->json([
            'message' => $message,

            'data' => $updated->load([
                'registration.user:id,name,email',
                'registration.seminar',
            ]),
        ]);
    }
}