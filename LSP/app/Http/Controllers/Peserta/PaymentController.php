<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    // ==================================================
    // 1. DAFTAR TAGIHAN DAN PEMBAYARAN
    // ==================================================

    public function index(Request $request)
    {
        $validated = $request->validate([
            'detail' => 'nullable|integer|min:1',
        ]);

        $selectedRegistration = null;

        if (!empty($validated['detail'])) {

            $selectedRegistration = $request->user()
                ->registrations()
                ->where('status', 'approved')
                ->with(['seminar', 'payment'])
                ->findOrFail($validated['detail']);

        }

        return $this->renderPage(
            $request,
            $selectedRegistration ? 'show' : 'index',
            $selectedRegistration
        );
    }


    // ==================================================
    // 2. MODAL KONFIRMASI PEMBAYARAN
    // ==================================================

    public function create(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Memastikan pendaftaran milik peserta yang login
        $registration = $request->user()
            ->registrations()
            ->with(['seminar', 'payment'])
            ->findOrFail($validated['registration_id']);

        if ($registration->status !== 'approved') {

            return $this->paymentConflict(
                $request,
                'Pendaftaran belum disetujui oleh admin.'
            );

        }

        // Hanya pembayaran baru atau rejected yang diperbolehkan
        if (
            $registration->payment
            && $registration->payment->status !== 'rejected'
        ) {

            return $this->paymentConflict(
                $request,
                'Pembayaran sudah dikonfirmasi sebelumnya.'
            );

        }

        if ($request->expectsJson()) {
            return response()->json($registration);
        }

        return $this->renderPage(
            $request,
            'create',
            $registration
        );
    }


    // ==================================================
    // 3. MENYIMPAN KONFIRMASI PEMBAYARAN
    // ==================================================

    public function store(Request $request)
    {
        $validated = $request->validate([

            'registration_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'sender_name' => [
                'required',
                'string',
                'max:100',
            ],

            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:1',
                'max:9999999999.99',
            ],

            'payment_method' => [
                'required',
                'string',
                'max:50',
            ],

            'payment_date' => [
                'required',
                'date',
                'before_or_equal:now',
            ],

            'payment_proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ], [

            'registration_id.required' =>
                'Pendaftaran wajib dipilih.',

            'sender_name.required' =>
                'Nama pengirim wajib diisi.',

            'sender_name.max' =>
                'Nama pengirim maksimal 100 karakter.',

            'amount.required' =>
                'Nominal pembayaran wajib diisi.',

            'amount.numeric' =>
                'Nominal pembayaran harus berupa angka.',

            'amount.decimal' =>
                'Nominal pembayaran maksimal dua angka desimal.',

            'amount.min' =>
                'Nominal pembayaran minimal Rp1.',

            'amount.max' =>
                'Nominal pembayaran melebihi batas yang diperbolehkan.',

            'payment_method.required' =>
                'Metode pembayaran wajib diisi.',

            'payment_method.max' =>
                'Metode pembayaran maksimal 50 karakter.',

            'payment_date.required' =>
                'Tanggal pembayaran wajib diisi.',

            'payment_date.date' =>
                'Format tanggal pembayaran tidak valid.',

            'payment_date.before_or_equal' =>
                'Tanggal pembayaran tidak boleh melebihi waktu sekarang.',

            'payment_proof.required' =>
                'Bukti pembayaran wajib diunggah.',

            'payment_proof.image' =>
                'Bukti pembayaran harus berupa gambar.',

            'payment_proof.mimes' =>
                'Bukti pembayaran harus berformat JPG, JPEG, PNG, atau WEBP.',

            'payment_proof.max' =>
                'Ukuran bukti pembayaran maksimal 2 MB.',

        ]);

        $user = $request->user();

        $newProof = null;

        try {

            [$payment, $oldProof] = DB::transaction(
                function () use (
                    $request,
                    $user,
                    $validated,
                    &$newProof
                ) {

                    // Mengunci pendaftaran milik peserta
                    $registration = $user->registrations()
                        ->whereKey($validated['registration_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Pendaftaran harus disetujui
                    if ($registration->status !== 'approved') {

                        throw ValidationException::withMessages([
                            'registration_id' =>
                                'Pendaftaran belum disetujui oleh admin.',
                        ]);

                    }

                    // Memastikan nominal sesuai tagihan
                    $amount = number_format(
                        (float) $validated['amount'],
                        2,
                        '.',
                        ''
                    );

                    if ($amount !== (string) $registration->amount_due) {

                        throw ValidationException::withMessages([
                            'amount' =>
                                'Nominal pembayaran harus sesuai dengan jumlah tagihan.',
                        ]);

                    }

                    // Mengunci pembayaran
                    $payment = Payment::where(
                        'registration_id',
                        $registration->id
                    )
                        ->lockForUpdate()
                        ->first();

                    // Mencegah pembayaran ganda
                    if (
                        $payment
                        && $payment->status !== 'rejected'
                    ) {

                        throw ValidationException::withMessages([
                            'registration_id' =>
                                'Pembayaran sudah dikonfirmasi sebelumnya.',
                        ]);

                    }

                    $oldProof = $payment?->payment_proof;

                    // Menyimpan bukti pembayaran di private storage
                    $newProof = Uploads::store(
                        $request->file('payment_proof'),
                        'payments',
                        'local'
                    );

                    // Membuat data baru atau memperbarui pembayaran rejected
                    $payment ??= new Payment();

                    $payment->registration_id =
                        $registration->id;

                    $payment->amount =
                        $registration->amount_due;

                    $payment->sender_name =
                        $validated['sender_name'];

                    $payment->payment_method =
                        $validated['payment_method'];

                    $payment->payment_date =
                        $validated['payment_date'];

                    $payment->payment_proof =
                        $newProof;

                    $payment->status =
                        'pending';

                    $payment->rejection_reason =
                        null;

                    $payment->save();

                    return [
                        $payment,
                        $oldProof,
                    ];

                }
            );

        } catch (Throwable $exception) {

            // Menghapus file baru jika penyimpanan gagal
            Uploads::remove($newProof, 'local');

            throw $exception;

        }

        // Menghapus bukti lama setelah update berhasil
        if ($oldProof && $oldProof !== $newProof) {

            Uploads::remove(
                $oldProof,
                'local'
            );

        }

        $message = 'Konfirmasi pembayaran berhasil dikirim. '
            . 'Silakan tunggu verifikasi dari admin.';

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,
                'payment' => $payment->fresh(),
            ], $payment->wasRecentlyCreated ? 201 : 200);

        }

        return redirect()
            ->route('peserta.payments.index', [
                'status' => 'pending',
            ])
            ->with('success', $message);
    }


    // ==================================================
    // 4. PREVIEW DAN DOWNLOAD BUKTI PEMBAYARAN
    // ==================================================

    public function proof(Request $request, Payment $payment)
    {
        // Memastikan bukti pembayaran milik peserta
        abort_unless(
            $payment->registration()
                ->where('user_id', $request->user()->id)
                ->exists(),
            404
        );

        $disk = Storage::disk('local');

        $path = $payment->payment_proof;

        abort_unless(
            $path && $disk->exists($path),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        $headers = [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];

        // Preview gambar
        if ($request->boolean('preview')) {

            $mimeType = $disk->mimeType($path);

            abort_unless(
                in_array($mimeType, [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                ], true),
                415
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

        // Download gambar
        return $disk->download(
            $path,
            basename($path),
            $headers
        );
    }


    // ==================================================
    // 5. RENDER SINGLE-PAGE PAYMENT
    // ==================================================

    private function renderPage(
        Request $request,
        string $mode = 'index',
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
                'in:unpaid,pending,approved,rejected',
            ],

        ]);

        $search = $validated['search'] ?? null;
        $status = $validated['status'] ?? null;

        // Hanya pendaftaran yang sudah disetujui
        $baseQuery = $request->user()
            ->registrations()
            ->where('status', 'approved');

        // Menghitung jumlah tagihan berdasarkan status
        $counts = [
            'all' => (clone $baseQuery)->count(),

            'unpaid' => (clone $baseQuery)
                ->whereDoesntHave('payment')
                ->count(),
        ];

        foreach (['pending', 'approved', 'rejected'] as $paymentStatus) {

            $counts[$paymentStatus] = (clone $baseQuery)
                ->whereHas(
                    'payment',
                    fn ($query) =>
                        $query->where('status', $paymentStatus)
                )
                ->count();

        }

        // Mengambil tagihan beserta relasi pembayaran
        $query = (clone $baseQuery)
            ->with(['seminar', 'payment'])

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

                        ->orWhereHas(
                            'seminar',
                            fn ($query) =>
                                $query->where(
                                    'title',
                                    'like',
                                    $keyword
                                )
                        );

                    });

                }
            );

        // Filter status pembayaran
        if ($status === 'unpaid') {

            $query->whereDoesntHave('payment');

        } elseif ($status) {

            $query->whereHas(
                'payment',
                fn ($query) =>
                    $query->where('status', $status)
            );

        }

        $registrations = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(6)
            ->appends(array_filter([
                'search' => $search,
                'status' => $status,
            ], fn ($value) =>
                $value !== null && $value !== ''
            ))
            ->withPath(route('peserta.payments.index'));

        if ($request->expectsJson()) {

            if ($mode === 'show') {
                return response()->json($selectedRegistration);
            }

            return response()->json($registrations);

        }

        $bank = config('seminar.payment', []);

        $proofPath =
            $selectedRegistration?->payment?->payment_proof;

        $proofAvailable =
            $proofPath
            && Storage::disk('local')->exists($proofPath);

        return view('peserta.payments.index', compact(
            'registrations',
            'selectedRegistration',
            'search',
            'status',
            'counts',
            'bank',
            'mode',
            'proofAvailable'
        ));
    }


    // ==================================================
    // 6. MENANGANI KONFLIK PEMBAYARAN
    // ==================================================

    private function paymentConflict(
        Request $request,
        string $message
    ) {
        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,
            ], 409);

        }

        return redirect()
            ->route('peserta.payments.index')
            ->with('error', $message);
    }
}