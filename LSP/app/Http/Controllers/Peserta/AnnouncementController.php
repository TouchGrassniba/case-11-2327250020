<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    // Menampilkan daftar pengumuman
    public function index()
    {
        $announcements = Announcement::with([
            'user:id,name',
        ])->latest()
          ->paginate(10);

        return response()->json($announcements);
    }


    // Menampilkan detail pengumuman
    public function show(Announcement $announcement)
    {
        $announcement->load([
            'user:id,name',
        ]);

        return response()->json($announcement);
    }
}