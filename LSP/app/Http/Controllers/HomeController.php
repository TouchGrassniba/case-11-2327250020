<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $now = now();

        $seminars = Seminar::withCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ])
            ->where('status', 'open')
            ->where('registration_deadline', '>=', $now)
            ->where('event_date', '>', $now)
            ->orderBy('event_date')
            ->orderBy('id')
            ->limit(6)
            ->get();

        $announcements = Announcement::latest()
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('home', compact(
            'seminars',
            'announcements'
        ));
    }
}