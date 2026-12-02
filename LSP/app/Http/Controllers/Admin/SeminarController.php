<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class SeminarController extends Controller
{
    // ==================================================
    // 1. MENAMPILKAN DAFTAR SEMINAR
    // ==================================================

    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // ==================================================
    // 2. MENAMPILKAN MODAL TAMBAH SEMINAR
    // ==================================================

    public function create(Request $request)
    {
        $seminar = new Seminar([
            'status' => 'open',
        ]);

        return $this->renderPage(
            $request,
            'create',
            $seminar
        );
    }


    // ==================================================
    // 3. MENYIMPAN SEMINAR BARU
    // ==================================================

    public function store(Request $request)
    {
        $validated = $this->validateSeminar($request);

        $poster = null;

        unset($validated['poster']);

        try {

            if ($request->hasFile('poster')) {

                $poster = Uploads::store(
                    $request->file('poster'),
                    'seminars',
                    'public'
                );

            }

            $validated['poster'] = $poster;

            $seminar = Seminar::create($validated);

        } catch (Throwable $exception) {

            Uploads::remove($poster, 'public');

            throw $exception;

        }

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Seminar berhasil ditambahkan.',
                'seminar' => $seminar,
            ], 201);

        }

        return redirect()
            ->route('admin.seminars.index')
            ->with(
                'success',
                'Seminar berhasil ditambahkan.'
            );
    }


    // ==================================================
    // 4. MENAMPILKAN MODAL DETAIL SEMINAR
    // ==================================================

    public function show(Request $request, Seminar $seminar)
    {
        $seminar->loadCount([
            'registrations',

            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),

            'registrations as pending_count' => fn ($query) =>
                $query->where('status', 'pending'),

            'registrations as rejected_count' => fn ($query) =>
                $query->where('status', 'rejected'),
        ]);

        if ($request->expectsJson()) {

            return response()->json($seminar);

        }

        return $this->renderPage(
            $request,
            'show',
            $seminar
        );
    }


    // ==================================================
    // 5. MENAMPILKAN MODAL EDIT SEMINAR
    // ==================================================

    public function edit(Request $request, Seminar $seminar)
    {
        $seminar->loadCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ]);

        if ($request->expectsJson()) {

            return response()->json($seminar);

        }

        return $this->renderPage(
            $request,
            'edit',
            $seminar
        );
    }


    // ==================================================
    // 6. MEMPERBARUI SEMINAR
    // ==================================================

    public function update(Request $request, Seminar $seminar)
    {
        $validated = $this->validateSeminar(
            $request,
            true
        );

        $newPoster = null;

        unset($validated['poster']);

        try {

            // Simpan poster baru jika tersedia
            if ($request->hasFile('poster')) {

                $newPoster = Uploads::store(
                    $request->file('poster'),
                    'seminars',
                    'public'
                );

            }

            [$updatedSeminar, $oldPoster] = DB::transaction(
                function () use (
                    $seminar,
                    $validated,
                    $newPoster
                ) {

                    // Mengunci data seminar selama proses update
                    $lockedSeminar = Seminar::whereKey($seminar->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $approvedCount = $lockedSeminar
                        ->registrations()
                        ->where('status', 'approved')
                        ->count();

                    // Validasi kapasitas peserta
                    if ($validated['quota'] < $approvedCount) {

                        throw ValidationException::withMessages([
                            'quota' =>
                                'Kuota tidak boleh lebih kecil dari jumlah '
                                . 'pendaftaran yang telah disetujui ('
                                . $approvedCount . ').',
                        ]);

                    }

                    $oldPoster = $lockedSeminar->poster;

                    // Memperbarui informasi seminar
                    $lockedSeminar->fill($validated);

                    // Seminar tidak boleh kembali terbuka jika kuotanya
                    // sudah sama dengan jumlah peserta yang disetujui.
                    if ($approvedCount >= $lockedSeminar->quota) {

                        $lockedSeminar->status = 'closed';

                    }

                    // Ganti poster jika terdapat poster baru
                    if ($newPoster !== null) {

                        $lockedSeminar->poster = $newPoster;

                    }

                    $lockedSeminar->save();

                    return [
                        $lockedSeminar,
                        $oldPoster,
                    ];

                }
            );

        } catch (Throwable $exception) {

            // Hapus poster baru jika proses update gagal
            Uploads::remove($newPoster, 'public');

            throw $exception;

        }

        // Hapus poster lama setelah update berhasil
        if ($newPoster !== null && $oldPoster !== $newPoster) {

            Uploads::remove($oldPoster, 'public');

        }

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Seminar berhasil diperbarui.',
                'seminar' => $updatedSeminar,
            ]);

        }

        return redirect()
            ->route('admin.seminars.show', $updatedSeminar)
            ->with(
                'success',
                'Seminar berhasil diperbarui.'
            );
    }


    // ==================================================
    // 7. MENGHAPUS SEMINAR
    // ==================================================

    public function destroy(Request $request, Seminar $seminar)
    {
        $result = DB::transaction(function () use ($seminar) {

            $lockedSeminar = Seminar::whereKey($seminar->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Seminar yang memiliki pendaftaran tidak dapat dihapus
            if ($lockedSeminar->registrations()->exists()) {

                return [
                    'deleted' => false,
                    'poster' => null,
                ];

            }

            $poster = $lockedSeminar->poster;

            $lockedSeminar->delete();

            return [
                'deleted' => true,
                'poster' => $poster,
            ];

        });

        // Menangani seminar yang tidak dapat dihapus
        if (!$result['deleted']) {

            $message = 'Seminar tidak dapat dihapus karena '
                . 'sudah memiliki data pendaftaran.';

            if ($request->expectsJson()) {

                return response()->json([
                    'message' => $message,
                ], 409);

            }

            return redirect()
                ->route('admin.seminars.index')
                ->with('error', $message);
        }

        // Hapus poster setelah seminar berhasil dihapus
        Uploads::remove(
            $result['poster'],
            'public'
        );

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Seminar berhasil dihapus.',
            ]);

        }

        return redirect()
            ->route('admin.seminars.index')
            ->with(
                'success',
                'Seminar berhasil dihapus.'
            );
    }


    // ==================================================
    // 8. RENDER SINGLE-PAGE SEMINAR MANAGEMENT
    // ==================================================

    private function renderPage(
        Request $request,
        string $mode = 'index',
        ?Seminar $selectedSeminar = null
    ) {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                'in:open,closed',
            ],
        ]);

        $search = $validated['search'] ?? null;

        $status = $validated['status'] ?? null;

        $seminars = Seminar::query()

            // Menghitung jumlah pendaftaran
            ->withCount([
                'registrations',

                'registrations as approved_count' => fn ($query) =>
                    $query->where('status', 'approved'),
            ])

            // Pencarian seminar
            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {

                    $query->where(function ($query) use ($search) {

                        $query->where(
                            'title',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'speaker',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'location',
                            'like',
                            '%' . $search . '%'
                        );

                    });

                }
            )

            // Filter status seminar
            ->when($status, function ($query) use ($status) {

                $query->where('status', $status);

            })

            // Mengurutkan seminar terbaru
            ->latest()
            ->orderByDesc('id')

            // Pagination
            ->paginate(10)
            ->withQueryString()
            ->withPath(route('admin.seminars.index'));

        if ($mode === 'index' && $request->expectsJson()) {

            return response()->json($seminars);

        }

        // Seluruh mode menggunakan satu file Blade
        return view('admin.seminars.index', compact(
            'seminars',
            'search',
            'status',
            'mode',
            'selectedSeminar'
        ));
    }


    // ==================================================
    // 9. VALIDASI DATA SEMINAR
    // ==================================================

    private function validateSeminar(
        Request $request,
        bool $isUpdate = false
    ): array {

        $eventRules = [
            'required',
            'date',
        ];

        $deadlineRules = [
            'required',
            'date',
            'before_or_equal:event_date',
        ];

        // Seminar baru harus memiliki jadwal di masa mendatang
        if (!$isUpdate) {

            $eventRules[] = 'after:now';

            $deadlineRules[] = 'after:now';

        }

        return $request->validate([

            // Judul seminar
            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'kategori' => ['required', 'string', Rule::in(Seminar::KATEGORI)],

            // Deskripsi seminar
            'description' => [
                'required',
                'string',
            ],

            // Nama pembicara
            'speaker' => [
                'required',
                'string',
                'max:150',
            ],

            // Tanggal pelaksanaan
            'event_date' => $eventRules,

            // Batas pendaftaran
            'registration_deadline' => $deadlineRules,

            // Lokasi seminar
            'location' => [
                'required',
                'string',
                'max:255',
            ],

            // Biaya seminar
            'price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:1',
                'max:9999999999.99',
            ],

            // Kuota peserta
            'quota' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            // Poster seminar
            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Video pendukung
            'video_url' => [
                'nullable',
                'url:http,https',
                'max:500',
            ],

            // Status seminar
            'status' => [
                'required',
                'in:open,closed',
            ],

        ], [

            // Judul
            'title.required' =>
                'Judul seminar wajib diisi.',

            'title.max' =>
                'Judul seminar maksimal 200 karakter.',

            'kategori.required' => 'Kategori seminar wajib dipilih.',
            'kategori.in' => 'Kategori seminar tidak valid.',

            // Deskripsi
            'description.required' =>
                'Deskripsi seminar wajib diisi.',

            // Pembicara
            'speaker.required' =>
                'Nama pembicara wajib diisi.',

            'speaker.max' =>
                'Nama pembicara maksimal 150 karakter.',

            // Tanggal pelaksanaan
            'event_date.required' =>
                'Tanggal pelaksanaan wajib diisi.',

            'event_date.date' =>
                'Format tanggal pelaksanaan tidak valid.',

            'event_date.after' =>
                'Tanggal pelaksanaan harus setelah waktu sekarang.',

            // Batas pendaftaran
            'registration_deadline.required' =>
                'Batas pendaftaran wajib diisi.',

            'registration_deadline.date' =>
                'Format batas pendaftaran tidak valid.',

            'registration_deadline.after' =>
                'Batas pendaftaran harus setelah waktu sekarang.',

            'registration_deadline.before_or_equal' =>
                'Batas pendaftaran tidak boleh melebihi tanggal pelaksanaan.',

            // Lokasi
            'location.required' =>
                'Lokasi seminar wajib diisi.',

            'location.max' =>
                'Lokasi seminar maksimal 255 karakter.',

            // Biaya
            'price.required' =>
                'Biaya seminar wajib diisi.',

            'price.numeric' =>
                'Biaya seminar harus berupa angka.',

            'price.decimal' =>
                'Biaya seminar maksimal memiliki dua angka desimal.',

            'price.min' =>
                'Biaya seminar minimal Rp1.',

            'price.max' =>
                'Biaya seminar melebihi batas nominal yang diperbolehkan.',

            // Kuota
            'quota.required' =>
                'Kuota peserta wajib diisi.',

            'quota.integer' =>
                'Kuota peserta harus berupa bilangan bulat.',

            'quota.min' =>
                'Kuota seminar minimal satu peserta.',

            'quota.max' =>
                'Kuota peserta melebihi batas yang diperbolehkan.',

            // Poster
            'poster.image' =>
                'Poster harus berupa gambar.',

            'poster.mimes' =>
                'Poster harus berformat JPG, JPEG, PNG, atau WEBP.',

            'poster.max' =>
                'Ukuran poster maksimal 2 MB.',

            // Video
            'video_url.url' =>
                'URL video harus berupa tautan HTTP atau HTTPS yang valid.',

            'video_url.max' =>
                'URL video maksimal 500 karakter.',

            // Status
            'status.required' =>
                'Status seminar wajib dipilih.',

            'status.in' =>
                'Status seminar tidak valid.',

        ]);
    }
}
