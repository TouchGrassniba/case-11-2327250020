<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Seminar;

class SeminarController extends Controller
{
    // Menampilkan seminar yang tersedia
    public function index()
    {
        $seminars = Seminar::withCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),

        ])->where('status', 'open')
          ->where('registration_deadline', '>=', now())
          ->where('event_date', '>', now())
          ->orderBy('event_date')
          ->paginate(10);

        return response()->json($seminars);
    }


    // Menampilkan detail seminar
    public function show(Seminar $seminar)
    {
        $seminar->loadCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ]);

        return response()->json($seminar);
    }
}