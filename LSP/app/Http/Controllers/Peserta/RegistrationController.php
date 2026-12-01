<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    // ==================================================
    // 1. MENAMPILKAN DAFTAR PENDAFTARAN PESERTA
    // ==================================================

    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // ==================================================
    // 2. MENAMPILKAN DETAIL PENDAFTARAN
    // ==================================================

    public function show(
        Request $request,
        Registration $registration
    ) {
        // Memastikan pendaftaran merupakan milik peserta
        abort_unless(
            (int) $registration->user_id
                === (int) $request->user()->id,
            404
        );

        $registration->load([
            'seminar',
            'payment',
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
    // 3. PENDAFTARAN SEMINAR
    // ==================================================

    public function store(Request $request)
    {
        $validated = $request->validate([

            'seminar_id' => [
                'required',
                'integer',
                'exists:seminars,id',
            ],

        ], [

            'seminar_id.required' =>
                'Seminar wajib dipilih.',

            'seminar_id.exists' =>
                'Seminar tidak ditemukan.',

        ]);

        $user = $request->user();

        $registration = DB::transaction(
            function () use ($user, $validated) {

                // Mengunci seminar selama proses pendaftaran
                $seminar = Seminar::whereKey(
                    $validated['seminar_id']
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $now = now();


                // Validasi status seminar
                if ($seminar->status !== 'open') {

                    throw ValidationException::withMessages([
                        'seminar_id' =>
                            'Pendaftaran seminar telah ditutup.',
                    ]);

                }


                // Validasi batas pendaftaran
                if ($seminar->registration_deadline->lt($now)) {

                    throw ValidationException::withMessages([
                        'seminar_id' =>
                            'Batas waktu pendaftaran telah berakhir.',
                    ]);

                }


                // Validasi tanggal pelaksanaan
                if ($seminar->event_date->lte($now)) {

                    throw ValidationException::withMessages([
                        'seminar_id' =>
                            'Seminar telah dimulai atau berakhir.',
                    ]);

                }


                // Mencegah pendaftaran ganda
                $alreadyRegistered = Registration::where(
                    'user_id',
                    $user->id
                )
                    ->where(
                        'seminar_id',
                        $seminar->id
                    )
                    ->exists();

                if ($alreadyRegistered) {

                    throw ValidationException::withMessages([
                        'seminar_id' =>
                            'Anda sudah terdaftar pada seminar ini.',
                    ]);

                }


                // Menghitung kuota yang sudah digunakan
                $approvedCount = Registration::where(
                    'seminar_id',
                    $seminar->id
                )
                    ->where('status', 'approved')
                    ->count();

                if ($approvedCount >= $seminar->quota) {

                    // Menyelaraskan status seminar jika data sebelumnya
                    // sudah mencapai kuota tetapi status masih open.
                    if ($seminar->status === 'open') {

                        $seminar->status = 'closed';
                        $seminar->save();

                    }

                    // Return null agar perubahan status ikut ter-commit.
                    return null;

                }


                // Membuat pendaftaran baru
                return $user->registrations()->create([

                    'seminar_id' => $seminar->id,

                    'registration_code' =>
                        'REG-' . Str::ulid(),

                    'amount_due' => $seminar->price,

                ]);

            }
        );

        if ($registration === null) {

            throw ValidationException::withMessages([
                'seminar_id' =>
                    'Kuota seminar telah penuh.',
            ]);

        }

        $message = 'Pendaftaran berhasil diajukan. '
            . 'Silakan tunggu verifikasi dari admin.';


        // JSON Response
        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,

                'registration' => $registration->fresh(),

            ], 201);

        }


        // Web Response
        return redirect()
            ->route(
                'peserta.seminars.show',
                $registration->seminar_id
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

        ]);

        $search = $validated['search'] ?? null;

        $status = $validated['status'] ?? null;

        $user = $request->user();


        // Mengambil pendaftaran milik peserta yang login
        $registrations = $user->registrations()

            ->with([
                'seminar',
                'payment',
            ])


            // Pencarian berdasarkan kode dan judul seminar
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


            // Filter status pendaftaran
            ->when(
                $status,
                function ($query) use ($status) {

                    $query->where('status', $status);

                }
            )


            // Mengurutkan pendaftaran terbaru
            ->latest()
            ->orderByDesc('id')


            // Pagination
            ->paginate(6)
            ->withQueryString()
            ->withPath(route('peserta.registrations.index'));


        // JSON Response
        if (
            $selectedRegistration === null
            && $request->expectsJson()
        ) {

            return response()->json($registrations);

        }


        // Menghitung jumlah pendaftaran berdasarkan status
        $statusCounts = $user->registrations()

            ->selectRaw('status, COUNT(*) as total')

            ->groupBy('status')

            ->pluck('total', 'status');


        // Jumlah pendaftaran untuk filter tabs
        $counts = [

            'all' =>
                (int) $statusCounts->sum(),

            'pending' =>
                (int) ($statusCounts['pending'] ?? 0),

            'approved' =>
                (int) ($statusCounts['approved'] ?? 0),

            'rejected' =>
                (int) ($statusCounts['rejected'] ?? 0),

        ];


        // Daftar dan detail menggunakan satu file Blade
        return view('peserta.registrations.index', compact(

            'registrations',

            'search',

            'status',

            'counts',

            'selectedRegistration'

        ));
    }
}
