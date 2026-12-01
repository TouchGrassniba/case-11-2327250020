<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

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
    // 2. MENAMPILKAN DETAIL PENGUMUMAN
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
            $announcement
        );
    }


    // ==================================================
    // 3. RENDER SINGLE-PAGE ANNOUNCEMENT
    // ==================================================

    private function renderPage(
        Request $request,
        ?Announcement $selectedAnnouncement = null
    ) {
        $validated = $request->validate([

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sort' => [
                'nullable',
                'in:newest,oldest',
            ],

        ]);

        $search = $validated['search'] ?? null;

        $sort = $validated['sort'] ?? 'newest';


        // Mengambil seluruh pengumuman yang dipublikasikan
        $query = Announcement::query()

            ->with('user:id,name')

            // Pencarian berdasarkan judul dan isi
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
                        );

                    });

                }
            );


        // Pengurutan pengumuman
        if ($sort === 'oldest') {

            $query->oldest()
                ->orderBy('id');

        } else {

            $query->latest()
                ->orderByDesc('id');

        }


        // Pagination
        $announcements = $query

            ->paginate(9)

            ->withQueryString()

            ->withPath(
                route('peserta.announcements.index')
            );


        // JSON Response
        if (
            $selectedAnnouncement === null
            && $request->expectsJson()
        ) {

            return response()->json($announcements);

        }


        // Web Response
        return view('peserta.announcements.index', compact(

            'announcements',

            'search',

            'sort',

            'selectedAnnouncement'

        ));
    }
}