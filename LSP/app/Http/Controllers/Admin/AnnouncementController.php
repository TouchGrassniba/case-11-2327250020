<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AnnouncementController extends Controller
{
    // Menampilkan seluruh pengumuman
    public function index(Request $request)
    {
        return $this->renderPage($request);
    }


    // Menampilkan halaman tambah pengumuman
    public function create(Request $request)
    {
        return $this->renderPage(
            $request,
            'create',
            new Announcement()
        );
    }


    // Menyimpan pengumuman baru
    public function store(Request $request)
    {
        $data = $this->validated($request);

        unset($data['image']);

        $path = $request->hasFile('image')
            ? Uploads::store(
                $request->file('image'),
                'announcements',
                'public'
            )
            : null;

        try {
            $announcement = $request->user()
                ->announcements()
                ->create(
                    $data + ['image' => $path]
                );

        } catch (Throwable $e) {

            Uploads::remove($path, 'public');

            throw $e;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengumuman berhasil dibuat.',
                'data' => $announcement,
            ], 201);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }


    // Menampilkan detail pengumuman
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


    // Menampilkan data pengumuman yang akan diedit
    public function edit(
        Request $request,
        Announcement $announcement
    )
    {
        if ($request->expectsJson()) {
            return response()->json($announcement);
        }

        return $this->renderPage(
            $request,
            'edit',
            $announcement
        );
    }


    // Memperbarui pengumuman
    public function update(
        Request $request,
        Announcement $announcement
    )
    {
        $data = $this->validated($request);

        unset($data['image']);

        $path = $request->hasFile('image')
            ? Uploads::store(
                $request->file('image'),
                'announcements',
                'public'
            )
            : null;

        try {
            [$updated, $old] = DB::transaction(
                function () use ($announcement, $data, $path) {

                    $locked = Announcement::whereKey(
                        $announcement->id
                    )->lockForUpdate()
                     ->firstOrFail();

                    $old = $locked->image;

                    $locked->fill($data);

                    if ($path !== null) {
                        $locked->image = $path;
                    }

                    $locked->save();

                    return [$locked, $old];
                }
            );

        } catch (Throwable $e) {

            Uploads::remove($path, 'public');

            throw $e;
        }

        if ($path !== null) {
            Uploads::remove($old, 'public');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengumuman berhasil diperbarui.',
                'data' => $updated,
            ]);
        }

        return redirect()
            ->route('admin.announcements.show', $updated)
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }


    // Menghapus pengumuman
    public function destroy(Announcement $announcement)
    {
        $old = DB::transaction(
            function () use ($announcement) {

                $locked = Announcement::whereKey(
                    $announcement->id
                )->lockForUpdate()
                 ->firstOrFail();

                $old = $locked->image;

                $locked->delete();

                return $old;
            }
        );

        Uploads::remove($old, 'public');

        if ($_REQUEST->expectsJson()) {
            return response()->json([
                'message' => 'Pengumuman berhasil dihapus.'
            ]);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }


    private function renderPage(
        Request $request,
        string $mode = 'index',
        ?Announcement $selectedAnnouncement = null
    ) {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $search = $validated['search'] ?? null;

        $announcements = Announcement::query()
            ->with('user:id,name')
            ->when(
                $search !== null && $search !== '',
                function ($query) use ($search) {
                    $keyword = '%' . $search . '%';

                    $query->where(function ($query) use ($keyword) {
                        $query->where('title', 'like', $keyword)
                            ->orWhere('content', 'like', $keyword)
                            ->orWhereHas('user', function ($query) use ($keyword) {
                                $query->where('name', 'like', $keyword);
                            });
                    });
                }
            )
            ->latest()
            ->orderByDesc('id')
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


    // Validasi input pengumuman
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',

            'content' => 'required|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
