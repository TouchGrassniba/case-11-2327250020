<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Seminar;
use App\Models\Registration;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        $statistics = [
            'users' => User::where('role', 'peserta')
                ->count(),

            'seminars' => Seminar::where('status', 'open')
                ->where('registration_deadline', '>=', $now)
                ->where('event_date', '>', $now)
                ->count(),

            'registrations' => Registration::count(),

            'payments' => Payment::where('status', 'approved')
                ->count(),
        ];

        $pending = [
            'users' => User::where('role', 'peserta')
                ->where('status', 'pending')
                ->count(),

            'registrations' => Registration::where(
                'status', 'pending'
            )->count(),

            'payments' => Payment::where(
                'status', 'pending'
            )->count(),
        ];

        $totalRevenue = Payment::where('status', 'approved')
            ->sum('amount');

        $recentRegistrations = Registration::with([
                'user',
                'seminar',
                'payment',
            ])
            ->latest()
            ->limit(5)
            ->get();

        // Aktivitas pendaftaran 7 hari terakhir
        $chart = collect(range(6, 0))->map(function ($offset) use ($now) {

            $date = $now->copy()
                ->subDays($offset)
                ->startOfDay();

            return [
                'date' => $date->locale('id')
                    ->translatedFormat('d M'),

                'total' => Registration::where(
                    'created_at', '>=', $date
                )->where(
                    'created_at', '<', $date->copy()->addDay()
                )->count(),
            ];
        });

        return view('admin.dashboard', compact(
            'statistics',
            'pending',
            'totalRevenue',
            'recentRegistrations',
            'chart'
        ));
    }
}