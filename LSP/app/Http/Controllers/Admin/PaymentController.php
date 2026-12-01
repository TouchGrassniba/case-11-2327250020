<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // ==================================================
    // 1. MENAMPILKAN DAFTAR PEMBAYARAN
    // ==================================================

    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // ==================================================
    // 2. MENAMPILKAN MODAL DETAIL PEMBAYARAN
    // ==================================================

    public function show(Request $request, Payment $payment)
    {
        $payment->load([
            'registration.user:id,name,email,phone,institution,status',
            'registration.seminar',
        ]);

        if ($request->expectsJson()) {

            return response()->json($payment);

        }

        $proofAvailable = $payment->payment_proof
            && Storage::disk('local')->exists(
                $payment->payment_proof
            );

        return $this->renderPage(
            $request,
            $payment,
            (bool) $proofAvailable
        );
    }


    // ==================================================
    // 3. PREVIEW DAN DOWNLOAD BUKTI PEMBAYARAN
    // ==================================================

    public function proof(Request $request, Payment $payment)
    {
        abort_unless(
            $request->user()?->isAdmin(),
            403
        );

        $disk = Storage::disk('local');

        $path = $payment->payment_proof;

        abort_unless(
            $path && $disk->exists($path),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        $mimeType = $disk->mimeType($path);

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        $headers = [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];

        // Menampilkan gambar langsung pada website
        if ($request->boolean('preview')) {

            abort_unless(
                in_array($mimeType, $allowedTypes, true),
                415,
                'Format bukti pembayaran tidak didukung.'
            );

            return $disk->response(
                $path,
                basename($path),
                array_merge($headers, [
                    'Content-Type' => $mimeType,
                ]),
                'inline'
            );

        }

        // Mengunduh bukti pembayaran
        return $disk->download(
            $path,
            basename($path),
            array_merge($headers, [
                'Content-Type' => 'application/octet-stream',
            ])
        );
    }


    // ==================================================
    // 4. VERIFIKASI PEMBAYARAN
    // ==================================================

    public function verify(Request $request, Payment $payment)
    {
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
            function () use ($payment, $validated) {

                // Mengunci pendaftaran
                $registration = Registration::whereKey(
                    $payment->registration_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengunci pembayaran
                $lockedPayment = Payment::whereKey($payment->id)
                    ->where(
                        'registration_id',
                        $registration->id
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mencegah verifikasi ganda
                if ($lockedPayment->status !== 'pending') {

                    return 'Pembayaran ini sudah diverifikasi sebelumnya.';

                }

                // Validasi khusus persetujuan
                if ($validated['status'] === 'approved') {

                    // Pendaftaran harus sudah disetujui
                    if ($registration->status !== 'approved') {

                        return 'Pembayaran tidak dapat disetujui karena pendaftaran belum disetujui.';

                    }

                    // Nominal pembayaran harus sesuai tagihan
                    if (
                        (string) $lockedPayment->amount
                        !== (string) $registration->amount_due
                    ) {

                        return 'Nominal pembayaran tidak sesuai dengan jumlah tagihan.';

                    }

                    // Memastikan bukti pembayaran tersedia
                    if (
                        !$lockedPayment->payment_proof
                        || !Storage::disk('local')->exists(
                            $lockedPayment->payment_proof
                        )
                    ) {

                        return 'Bukti pembayaran tidak ditemukan.';

                    }

                }

                // Menyimpan hasil verifikasi
                $lockedPayment->status =
                    $validated['status'];

                $lockedPayment->rejection_reason =
                    $validated['status'] === 'rejected'
                        ? $validated['rejection_reason']
                        : null;

                $lockedPayment->save();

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
                ->route('admin.payments.show', $payment)
                ->with('error', $error);

        }

        $message = $validated['status'] === 'approved'
            ? 'Pembayaran berhasil disetujui.'
            : 'Pembayaran berhasil ditolak.';

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,

                'payment' => $payment->fresh([
                    'registration.seminar',
                ]),
            ]);

        }

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', $message);
    }


    // ==================================================
    // 5. RENDER SINGLE-PAGE PAYMENT MANAGEMENT
    // ==================================================

    private function renderPage(
        Request $request,
        ?Payment $selectedPayment = null,
        bool $proofAvailable = false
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

        $payments = Payment::query()

            ->with([
                'registration.user:id,name,email,phone,institution',
                'registration.seminar',
            ])

            // Pencarian pembayaran
            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {

                    $keyword = '%' . $search . '%';

                    $query->where(function ($query) use ($keyword) {

                        $query->where(
                            'sender_name',
                            'like',
                            $keyword
                        )

                        ->orWhereHas(
                            'registration',
                            function ($query) use ($keyword) {

                                $query->where(
                                    'registration_code',
                                    'like',
                                    $keyword
                                );

                            }
                        )

                        ->orWhereHas(
                            'registration.user',
                            function ($query) use ($keyword) {

                                $query->where(
                                    function ($query) use ($keyword) {

                                        $query->where(
                                            'name',
                                            'like',
                                            $keyword
                                        )
                                        ->orWhere(
                                            'email',
                                            'like',
                                            $keyword
                                        );

                                    }
                                );

                            }
                        )

                        ->orWhereHas(
                            'registration.seminar',
                            function ($query) use ($keyword) {

                                $query->where(
                                    'title',
                                    'like',
                                    $keyword
                                );

                            }
                        );

                    });

                }
            )

            // Filter status pembayaran
            ->when($status, function ($query) use ($status) {

                $query->where('status', $status);

            })

            // Filter seminar
            ->when(
                $seminarId,
                function ($query) use ($seminarId) {

                    $query->whereHas(
                        'registration',
                        function ($query) use ($seminarId) {

                            $query->where(
                                'seminar_id',
                                $seminarId
                            );

                        }
                    );

                }
            )

            // Urutkan berdasarkan konfirmasi terakhir
            ->orderByDesc('updated_at')
            ->orderByDesc('id')

            ->paginate(10)
            ->withQueryString()
            ->withPath(route('admin.payments.index'));

        if (
            $selectedPayment === null
            && $request->expectsJson()
        ) {

            return response()->json($payments);

        }

        $seminarOptions = Seminar::orderBy('title')
            ->orderBy('id')
            ->pluck('title', 'id');

        return view('admin.payments.index', compact(
            'payments',
            'search',
            'status',
            'seminarId',
            'seminarOptions',
            'selectedPayment',
            'proofAvailable'
        ));
    }
}