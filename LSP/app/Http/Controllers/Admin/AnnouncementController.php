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
    public function index()
    {
        $announcements = Announcement::with([
            'user:id,name',
        ])->latest()
          ->paginate(10);

        return response()->json($announcements);
    }


    // Menampilkan halaman tambah pengumuman
    public function create()
    {
        return response()->json([
            'message' => 'Form tambah pengumuman'
        ]);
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

        return response()->json([
            'message' => 'Pengumuman berhasil dibuat.',
            'data' => $announcement,
        ], 201);
    }


    // Menampilkan data pengumuman yang akan diedit
    public function edit(Announcement $announcement)
    {
        return response()->json($announcement);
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

        return response()->json([
            'message' => 'Pengumuman berhasil diperbarui.',
            'data' => $updated,
        ]);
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

        return response()->json([
            'message' => 'Pengumuman berhasil dihapus.'
        ]);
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