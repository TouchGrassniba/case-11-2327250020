<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\Announcement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now = now();

        // Seminar mendatang yang telah terkonfirmasi
        $upcomingSeminars = Registration::with('seminar')
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereHas('payment', function ($query) {
                $query->where('status', 'approved');
            })
            ->whereHas('seminar', function ($query) use ($now) {
                $query->where('event_date', '>', $now);
            })
            ->orderBy(
                Seminar::select('event_date')
                    ->whereColumn(
                        'seminars.id',
                        'registrations.seminar_id'
                    )
            )
            ->limit(3)
            ->get();

        // Rekomendasi seminar yang masih tersedia
        $seminars = Seminar::withCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ])
            ->where('status', 'open')
            ->where('registration_deadline', '>=', $now)
            ->where('event_date', '>', $now)
            ->whereDoesntHave('registrations', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereRaw(
                '(select count(*) from registrations '
                . 'where registrations.seminar_id = seminars.id '
                . "and registrations.status = 'approved') < seminars.quota"
            )
            ->orderBy('event_date')
            ->orderBy('id')
            ->limit(3)
            ->get();

        // Tiga pengumuman terbaru
        $announcements = Announcement::latest()
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('peserta.dashboard', compact(
            'user',
            'upcomingSeminars',
            'seminars',
            'announcements'
        ));
    }
}
