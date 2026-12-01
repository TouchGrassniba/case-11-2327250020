<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\SeminarController
as AdminSeminarController;
use App\Http\Controllers\Peserta\SeminarController
as PesertaSeminarController;
use App\Http\Controllers\Admin\RegistrationController
as AdminRegistrationController;
use App\Http\Controllers\Peserta\RegistrationController
as PesertaRegistrationController;
use App\Http\Controllers\Admin\PaymentController
as AdminPaymentController;
use App\Http\Controllers\Peserta\PaymentController
as PesertaPaymentController;
use App\Http\Controllers\Admin\AnnouncementController
as AdminAnnouncementController;
use App\Http\Controllers\Peserta\AnnouncementController
as PesertaAnnouncementController;
use App\Http\Controllers\Admin\DashboardController
as AdminDashboardController;
use App\Http\Controllers\Peserta\DashboardController
as PesertaDashboardController;
// ==================================================
// PUBLIC ROUTE
// ==================================================

Route::get('/', [
    HomeController::class,
    'index'
])->name('home');


// ==================================================
// GUEST ROUTES
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.store');

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')
        ->name('login.authenticate');

});


// ==================================================
// AUTHENTICATED ROUTES
// ==================================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

    Route::get('/account-status', [
        AuthController::class,
        'accountStatus'
    ])->middleware('role:peserta')
        ->name('account.status');


    // Pengalihan dashboard berdasarkan role dan status

    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (!$user->isApproved()) {
            return redirect()->route('account.status');
        }

        return redirect()->route('peserta.dashboard');

    })->name('dashboard');

});


// ==================================================
// ADMIN ROUTES
// ==================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'Dashboard Admin',
                'user' => auth()->user()->name,
            ]);
        })->name('dashboard');


        // Verifikasi akun peserta
    
        Route::get('/users', [
            UserController::class,
            'index'
        ])->name('users.index');

        Route::get('/users/{user}', [
            UserController::class,
            'show'
        ])->name('users.show');

        Route::patch('/users/{user}/verify', [
            UserController::class,
            'verify'
        ])->name('users.verify');

        // CRUD Seminar
    
        Route::resource(
            'seminars',
            AdminSeminarController::class
        );

        // Verifikasi pendaftaran seminar
    
        Route::get('/registrations', [
            AdminRegistrationController::class,
            'index'
        ])->name('registrations.index');

        Route::get('/registrations/{registration}', [
            AdminRegistrationController::class,
            'show'
        ])->name('registrations.show');

        Route::patch('/registrations/{registration}/verify', [
            AdminRegistrationController::class,
            'verify'
        ])->name('registrations.verify');

        // Verifikasi pembayaran
    
        Route::get('/payments', [
            AdminPaymentController::class,
            'index'
        ])->name('payments.index');

        Route::get('/payments/{payment}', [
            AdminPaymentController::class,
            'show'
        ])->name('payments.show');

        Route::get('/payments/{payment}/proof', [
            AdminPaymentController::class,
            'proof'
        ])->name('payments.proof');

        Route::patch('/payments/{payment}/verify', [
            AdminPaymentController::class,
            'verify'
        ])->name('payments.verify');

        // CRUD Pengumuman
    
        Route::resource(
            'announcements',
            AdminAnnouncementController::class
        )->except('show');

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

    });


// ==================================================
// PESERTA ROUTES
// ==================================================

Route::prefix('peserta')
    ->name('peserta.')
    ->middleware(['auth', 'role:peserta', 'approved'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'Dashboard Peserta',
                'user' => auth()->user()->name,
            ]);
        })->name('dashboard');

        // Melihat Seminar
    
        Route::resource(
            'seminars',
            PesertaSeminarController::class
        )->only(['index', 'show']);

        // Pendaftaran seminar
    
        Route::resource(
            'registrations',
            PesertaRegistrationController::class
        )->only(['index', 'store', 'show']);

        // Konfirmasi pembayaran
    
        Route::resource(
            'payments',
            PesertaPaymentController::class
        )->only(['index', 'create', 'store']);

        Route::get('/payments/{payment}/proof', [
            PesertaPaymentController::class,
            'proof'
        ])->name('payments.proof');

        // Melihat pengumuman
    
        Route::resource(
            'announcements',
            PesertaAnnouncementController::class
        )->only(['index', 'show']);

        Route::get('/dashboard', [
            PesertaDashboardController::class,
            'index'
        ])->name('dashboard');

    });