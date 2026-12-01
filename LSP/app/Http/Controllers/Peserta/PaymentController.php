<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PaymentController extends Controller
{
    // Menampilkan riwayat pembayaran peserta
    public function index(Request $request)
    {
        $payments = Payment::whereHas(
            'registration',

            fn ($query) => $query->where(
                'user_id',
                $request->user()->id
            )

        )->with('registration.seminar')
         ->latest()
         ->paginate(10);

        return response()->json($payments);
    }


    // Menampilkan informasi tagihan pembayaran
    public function create(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => 'required|integer',
        ]);

        $registration = $request->user()
            ->registrations()
            ->with(['seminar', 'payment'])
            ->findOrFail($validated['registration_id']);

        abort_if(
            $registration->status !== 'approved',
            409,
            'Pendaftaran seminar belum disetujui.'
        );

        abort_if(
            $registration->payment &&
            $registration->payment->status !== 'rejected',
            409,
            'Pembayaran sudah dikirim atau diterima.'
        );

        return response()->json($registration);
    }


    // Melakukan konfirmasi pembayaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => 'required|integer',

            'amount' =>
                'required|numeric|decimal:0,2|min:1|max:9999999999.99',

            'sender_name' =>
                'required|string|max:100',

            'payment_method' =>
                'required|string|max:50',

            'payment_date' =>
                'required|date|before_or_equal:now',

            'payment_proof' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = null;

        try {
            [$payment, $old, $created] = DB::transaction(
                function () use ($request, $validated, &$path) {

                    // Mengambil pendaftaran milik peserta
                    $registration = $request->user()
                        ->registrations()
                        ->whereKey($validated['registration_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Memastikan pendaftaran sudah diterima
                    abort_if(
                        $registration->status !== 'approved',
                        409,
                        'Pendaftaran seminar belum disetujui.'
                    );

                    // Memastikan nominal sesuai tagihan
                    $amount = number_format(
                        (float) $validated['amount'],
                        2,
                        '.',
                        ''
                    );

                    abort_if(
                        $amount !== $registration->amount_due,
                        422,
                        'Nominal pembayaran tidak sesuai tagihan.'
                    );

                    // Memeriksa pembayaran sebelumnya
                    $payment = Payment::where(
                        'registration_id',
                        $registration->id
                    )->lockForUpdate()
                     ->first();

                    // Hanya pembayaran rejected yang dapat dikirim ulang
                    abort_if(
                        $payment && $payment->status !== 'rejected',
                        409,
                        'Pembayaran sudah dikirim atau diterima.'
                    );

                    $created = $payment === null;

                    $old = $payment?->payment_proof;

                    // Menyimpan bukti pembayaran secara privat
                    $path = Uploads::store(
                        $request->file('payment_proof'),
                        'payments',
                        'local'
                    );

                    // Membuat record baru jika belum pernah membayar
                    if (!$payment) {
                        $payment = new Payment();

                        $payment->registration_id =
                            $registration->id;
                    }

                    // Menyimpan informasi pembayaran
                    $payment->fill([
                        'amount' => $amount,
                        'sender_name' => $validated['sender_name'],
                        'payment_method' => $validated['payment_method'],
                        'payment_date' => $validated['payment_date'],
                        'payment_proof' => $path,
                    ]);

                    $payment->status = 'pending';
                    $payment->rejection_reason = null;

                    $payment->save();

                    return [$payment, $old, $created];
                }
            );

        } catch (Throwable $e) {

            // Menghapus file baru jika transaksi gagal
            Uploads::remove($path, 'local');

            throw $e;
        }

        // Menghapus bukti lama setelah transaksi berhasil
        Uploads::remove($old, 'local');

        return response()->json([
            'message' => 'Konfirmasi pembayaran berhasil dikirim.',

            'data' => $payment->load('registration.seminar'),

        ], $created ? 201 : 200);
    }


    // Mengunduh bukti pembayaran milik sendiri
    public function proof(Request $request, Payment $payment)
    {
        $payment->load('registration');

        abort_unless(
            $payment->registration->user_id === $request->user()->id,
            404
        );

        abort_unless(
            Storage::disk('local')->exists($payment->payment_proof),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        return Storage::disk('local')
            ->download($payment->payment_proof);
    }
}