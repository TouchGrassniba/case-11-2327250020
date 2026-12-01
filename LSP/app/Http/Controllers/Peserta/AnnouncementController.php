<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AnnouncementController extends Controller
{
    // ==================================================
    // 1. MENAMPILKAN DAFTAR PENGUMUMAN
    // ==================================================

    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // ==================================================
    // 2. MENAMPILKAN MODAL TAMBAH PENGUMUMAN
    // ==================================================

    public function create(Request $request)
    {
        return $this->renderPage(
            $request,
            'create',
            new Announcement()
        );
    }


    // ==================================================
    // 3. MENYIMPAN PENGUMUMAN BARU
    // ==================================================

    public function store(Request $request)
    {
        $validated = $this->validateAnnouncement($request);

        $image = null;

        unset($validated['image']);

        try {

            if ($request->hasFile('image')) {

                $image = Uploads::store(
                    $request->file('image'),
                    'announcements',
                    'public'
                );

            }

            $validated['image'] = $image;

            $announcement = $request->user()
                ->announcements()
                ->create($validated);

        } catch (Throwable $exception) {

            Uploads::remove($image, 'public');

            throw $exception;

        }

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Pengumuman berhasil dipublikasikan.',
                'announcement' => $announcement,
            ], 201);

        }

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Pengumuman berhasil dipublikasikan.'
            );
    }


    // ==================================================
    // 4. MENAMPILKAN MODAL DETAIL PENGUMUMAN
    // ==================================================

    public function show(
        Request $request,
        Announcement $announcement
    ) {
        $announcement->load('user:id,name');

        if ($request->expectsJson()) {

            return response()->json($announcement);

        }

        return $this->renderPage(
            $request,
            'show',
            $announcement
        );
    }


    // ==================================================
    // 5. MENAMPILKAN MODAL EDIT PENGUMUMAN
    // ==================================================

    public function edit(
        Request $request,
        Announcement $announcement
    ) {
        if ($request->expectsJson()) {

            return response()->json($announcement);

        }

        return $this->renderPage(
            $request,
            'edit',
            $announcement
        );
    }


    // ==================================================
    // 6. MEMPERBARUI PENGUMUMAN
    // ==================================================

    public function update(
        Request $request,
        Announcement $announcement
    ) {
        $validated = $this->validateAnnouncement($request);

        $newImage = null;

        unset($validated['image']);

        try {

            // Simpan gambar baru jika tersedia
            if ($request->hasFile('image')) {

                $newImage = Uploads::store(
                    $request->file('image'),
                    'announcements',
                    'public'
                );

            }

            [$updatedAnnouncement, $oldImage] = DB::transaction(
                function () use (
                    $announcement,
                    $validated,
                    $newImage
                ) {

                    $lockedAnnouncement = Announcement::whereKey(
                        $announcement->id
                    )
                        ->lockForUpdate()
                        ->firstOrFail();

                    $oldImage = $lockedAnnouncement->image;

                    // Memperbarui judul dan isi pengumuman
                    $lockedAnnouncement->fill($validated);

                    // Ganti gambar apabila terdapat gambar baru
                    if ($newImage !== null) {

                        $lockedAnnouncement->image = $newImage;

                    }

                    $lockedAnnouncement->save();

                    return [
                        $lockedAnnouncement,
                        $oldImage,
                    ];

                }
            );

        } catch (Throwable $exception) {

            Uploads::remove($newImage, 'public');

            throw $exception;

        }

        // Hapus gambar lama setelah update berhasil
        if ($newImage !== null && $oldImage !== $newImage) {

            Uploads::remove($oldImage, 'public');

        }

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Pengumuman berhasil diperbarui.',
                'announcement' => $updatedAnnouncement,
            ]);

        }

        return redirect()
            ->route(
                'admin.announcements.show',
                $updatedAnnouncement
            )
            ->with(
                'success',
                'Pengumuman berhasil diperbarui.'
            );
    }


    // ==================================================
    // 7. MENGHAPUS PENGUMUMAN
    // ==================================================

    public function destroy(
        Request $request,
        Announcement $announcement
    ) {
        $image = DB::transaction(function () use ($announcement) {

            $lockedAnnouncement = Announcement::whereKey(
                $announcement->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $image = $lockedAnnouncement->image;

            $lockedAnnouncement->delete();

            return $image;

        });

        // Hapus gambar setelah pengumuman berhasil dihapus
        Uploads::remove($image, 'public');

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Pengumuman berhasil dihapus.',
            ]);

        }

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Pengumuman berhasil dihapus.'
            );
    }


    // ==================================================
    // 8. RENDER SINGLE-PAGE ANNOUNCEMENT MANAGEMENT
    // ==================================================

    private function renderPage(
        Request $request,
        string $mode = 'index',
        ?Announcement $selectedAnnouncement = null
    ) {
        $validated = $request->validate([

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

        ]);

        $search = $validated['search'] ?? null;

        $announcements = Announcement::query()

            ->with('user:id,name')

            // Pencarian pengumuman
            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {

                    $keyword = '%' . $search . '%';

                    $query->where(function ($query) use ($keyword) {

                        $query->where(
                            'title',
                            'like',
                            $keyword
                        )

                        ->orWhere(
                            'content',
                            'like',
                            $keyword
                        )

                        ->orWhereHas('user', function ($query) use ($keyword) {

                            $query->where(
                                'name',
                                'like',
                                $keyword
                            );

                        });

                    });

                }
            )

            // Pengumuman terbaru
            ->latest()
            ->orderByDesc('id')

            // Pagination
            ->paginate(10)
            ->withQueryString()
            ->withPath(route('admin.announcements.index'));

        if ($mode === 'index' && $request->expectsJson()) {

            return response()->json($announcements);

        }

        return view('admin.announcements.index', compact(
            'announcements',
            'search',
            'mode',
            'selectedAnnouncement'
        ));
    }


    // ==================================================
    // 9. VALIDASI DATA PENGUMUMAN
    // ==================================================

    private function validateAnnouncement(
        Request $request
    ): array {

        return $request->validate([

            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'content' => [
                'required',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ], [

            'title.required' =>
                'Judul pengumuman wajib diisi.',

            'title.string' =>
                'Judul pengumuman harus berupa teks.',

            'title.max' =>
                'Judul pengumuman maksimal 200 karakter.',

            'content.required' =>
                'Isi pengumuman wajib diisi.',

            'content.string' =>
                'Isi pengumuman harus berupa teks.',

            'image.image' =>
                'File harus berupa gambar.',

            'image.mimes' =>
                'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',

            'image.max' =>
                'Ukuran gambar maksimal 2 MB.',

        ]);
    }
}
