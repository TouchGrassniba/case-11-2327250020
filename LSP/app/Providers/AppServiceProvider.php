<?php

namespace App\Providers;
use App\Models\Registration;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.peserta-layout', function ($view) {

            $user = auth()->user();

            if (!$user || $user->isAdmin() || !$user->isApproved()) {
                $view->with('participantNotifications', []);
                return;
            }

            $registrations = Registration::where(
                'user_id',
                $user->id
            );

            $recent = now()->subDays(7);

            $definitions = [

                // 1. Pendaftaran menunggu verifikasi
                [
                    'query' => (clone $registrations)
                        ->where('status', 'pending'),

                    'title' => 'Menunggu Verifikasi',

                    'description' =>
                        'pendaftaran sedang ditinjau oleh admin.',

                    'icon' => 'clock',

                    'color' => 'bg-amber-50 text-amber-600',

                    'action' => 'registrations',
                ],

                // 2. Belum melakukan pembayaran
                [
                    'query' => (clone $registrations)
                        ->where('status', 'approved')
                        ->whereDoesntHave('payment'),

                    'title' => 'Konfirmasi Pembayaran',

                    'description' =>
                        'pendaftaran telah disetujui dan memerlukan pembayaran.',

                    'icon' => 'wallet',

                    'color' => 'bg-indigo-50 text-indigo-600',

                    'action' => 'payment',
                ],

                // 3. Pembayaran menunggu verifikasi
                [
                    'query' => (clone $registrations)
                        ->where('status', 'approved')
                        ->whereHas('payment', function ($query) {
                            $query->where('status', 'pending');
                        }),

                    'title' => 'Pembayaran Sedang Ditinjau',

                    'description' =>
                        'bukti pembayaran menunggu verifikasi admin.',

                    'icon' => 'clock',

                    'color' => 'bg-amber-50 text-amber-600',

                    'action' => 'registrations',
                ],

                // 4. Pembayaran ditolak
                [
                    'query' => (clone $registrations)
                        ->where('status', 'approved')
                        ->whereHas('payment', function ($query) {
                            $query->where('status', 'rejected');
                        }),

                    'title' => 'Perbaiki Bukti Pembayaran',

                    'description' =>
                        'pembayaran ditolak dan perlu dikonfirmasi ulang.',

                    'icon' => 'exclamation-circle',

                    'color' => 'bg-rose-50 text-rose-600',

                    'action' => 'payment',
                ],

                // 5. Pendaftaran ditolak
                [
                    'query' => (clone $registrations)
                        ->where('status', 'rejected')
                        ->where('updated_at', '>=', $recent),

                    'title' => 'Pendaftaran Ditolak',

                    'description' =>
                        'pendaftaran ditolak dalam 7 hari terakhir.',

                    'icon' => 'x-circle',

                    'color' => 'bg-rose-50 text-rose-600',

                    'action' => 'registrations',
                ],

                // 6. Pendaftaran terkonfirmasi
                [
                    'query' => (clone $registrations)
                        ->where('status', 'approved')
                        ->whereHas('payment', function ($query) use ($recent) {
                            $query->where('status', 'approved')
                                ->where('updated_at', '>=', $recent);
                        }),

                    'title' => 'Pendaftaran Terkonfirmasi',

                    'description' =>
                        'pendaftaran berhasil dikonfirmasi dalam 7 hari terakhir.',

                    'icon' => 'check-circle',

                    'color' => 'bg-emerald-50 text-emerald-600',

                    'action' => 'registrations',
                ],

            ];

            $notifications = [];

            foreach ($definitions as $definition) {

                $query = $definition['query'];

                $count = (clone $query)->count();

                if ($count === 0) {
                    continue;
                }

                $href = route('peserta.registrations.index');

                // Arahkan langsung ke detail atau form pembayaran
                // apabila hanya terdapat satu pendaftaran terkait.
                if ($count === 1) {

                    $registrationId = (clone $query)
                        ->value('id');

                    if ($registrationId !== null) {

                        $href = $definition['action'] === 'payment'
                            ? route('peserta.payments.create', [
                                'registration_id' => $registrationId,
                            ])
                            : route(
                                'peserta.registrations.show',
                                $registrationId
                            );

                    }

                }

                $notifications[] = [
                    'title' => $definition['title'],

                    'description' =>
                        $count . ' ' . $definition['description'],

                    'icon' => $definition['icon'],

                    'color' => $definition['color'],

                    'count' => $count,

                    'href' => $href,
                ];

            }

            $view->with(
                'participantNotifications',
                $notifications
            );

        });
    }
}
