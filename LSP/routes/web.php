<?php

use Illuminate\Support\Facades\Route;

// Public & Authentication Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SeminarController as AdminSeminarController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

// Peserta Controllers
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\SeminarController as PesertaSeminarController;
use App\Http\Controllers\Peserta\RegistrationController as PesertaRegistrationController;
use App\Http\Controllers\Peserta\PaymentController as PesertaPaymentController;
use App\Http\Controllers\Peserta\AnnouncementController as PesertaAnnouncementController;


// ==================================================
// 1. PUBLIC ROUTES
// ==================================================

Route::get('/', [
    HomeController::class,
    'index'
])->name('home');


// ==================================================
// 2. GUEST ROUTES
// ==================================================

Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.store');


    // Login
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
// 3. AUTHENTICATED ROUTES
// ==================================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');


    // Status akun peserta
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
// 4. ADMIN ROUTES
// ==================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // ==========================================
        // 4.1. Dashboard
        // ==========================================

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');


        // ==========================================
        // 4.2. Verifikasi Akun Peserta
        // ==========================================

        Route::get('/users', [
            AdminUserController::class,
            'index'
        ])->name('users.index');

        Route::get('/users/{user}', [
            AdminUserController::class,
            'show'
        ])->name('users.show');

        Route::patch('/users/{user}/verify', [
            AdminUserController::class,
            'verify'
        ])->name('users.verify');


        // ==========================================
        // 4.3. CRUD Seminar
        // ==========================================

        Route::resource(
            'seminars',
            AdminSeminarController::class
        );


        // ==========================================
        // 4.4. Verifikasi Pendaftaran Seminar
        // ==========================================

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


        // ==========================================
        // 4.5. Verifikasi Pembayaran
        // ==========================================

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


        // ==========================================
        // 4.6. CRUD Pengumuman
        // ==========================================

        Route::resource(
            'announcements',
            AdminAnnouncementController::class
        );

    });


// ==================================================
// 5. PESERTA ROUTES
// ==================================================

Route::prefix('peserta')
    ->name('peserta.')
    ->middleware(['auth', 'role:peserta', 'approved'])
    ->group(function () {

        // ==========================================
        // 5.1. Dashboard
        // ==========================================

        Route::get('/dashboard', [
            PesertaDashboardController::class,
            'index'
        ])->name('dashboard');


        // ==========================================
        // 5.2. Katalog dan Detail Seminar
        // ==========================================

        Route::resource(
            'seminars',
            PesertaSeminarController::class
        )->only([
            'index',
            'show',
        ]);


        // ==========================================
        // 5.3. Pendaftaran Seminar
        // ==========================================

        Route::resource(
            'registrations',
            PesertaRegistrationController::class
        )->only([
            'index',
            'store',
            'show',
        ]);


        // ==========================================
        // 5.4. Konfirmasi Pembayaran
        // ==========================================

        Route::resource(
            'payments',
            PesertaPaymentController::class
        )->only([
            'index',
            'create',
            'store',
        ]);

        Route::get('/payments/{payment}/proof', [
            PesertaPaymentController::class,
            'proof'
        ])->name('payments.proof');


        // ==========================================
        // 5.5. Pengumuman
        // ==========================================

        Route::resource(
            'announcements',
            PesertaAnnouncementController::class
        )->only([
            'index',
            'show',
        ]);

    });