<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes - SPORTIVA Lapangan Miniso
|--------------------------------------------------------------------------
*/

// =================== PUBLIC ROUTES ===================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courts', [HomeController::class, 'courts'])->name('courts.index');
Route::get('/courts/{court}', [HomeController::class, 'courtDetail'])->name('courts.show');
Route::post('/api/check-availability', [HomeController::class, 'checkAvailability'])->name('courts.check-availability');
Route::get('/tournaments', [HomeController::class, 'tournaments'])->name('tournaments.index');
Route::get('/tournaments/{tournament:slug}', [HomeController::class, 'tournamentDetail'])->name('tournaments.show');

// =================== AUTH ROUTES ===================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =================== MEMBER ROUTES ===================
Route::middleware(['auth', 'role:member'])->prefix('member')->as('member.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Member\DashboardController::class, 'markNotificationAsRead'])->name('notifications.read');

    // Reservasi
    Route::get('/bookings', [\App\Http\Controllers\Member\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [\App\Http\Controllers\Member\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [\App\Http\Controllers\Member\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [\App\Http\Controllers\Member\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/proof', [\App\Http\Controllers\Member\BookingController::class, 'uploadPaymentProof'])->name('bookings.upload-proof');
    Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Member\BookingController::class, 'cancel'])->name('bookings.cancel');

    // Turnamen
    Route::get('/tournaments', [\App\Http\Controllers\Member\TournamentController::class, 'index'])->name('tournaments.index');
    Route::get('/tournaments/{tournament}/register', [\App\Http\Controllers\Member\TournamentController::class, 'registerForm'])->name('tournaments.register');
    Route::post('/tournaments/{tournament}/register', [\App\Http\Controllers\Member\TournamentController::class, 'storeRegistration'])->name('tournaments.store-registration');
    Route::get('/tournaments/registrations/{registration}', [\App\Http\Controllers\Member\TournamentController::class, 'showRegistration'])->name('tournaments.show');

    // Profil
    Route::get('/profile', [\App\Http\Controllers\Member\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\Member\ProfileController::class, 'update'])->name('profile.update');
});

// =================== CASHIER ROUTES ===================
Route::middleware(['auth', 'role:cashier,admin'])->prefix('cashier')->as('cashier.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Cashier\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [\App\Http\Controllers\Cashier\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [\App\Http\Controllers\Cashier\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/payments/{payment}/verify', [\App\Http\Controllers\Cashier\BookingController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/bookings/{booking}/pay-remaining', [\App\Http\Controllers\Cashier\BookingController::class, 'payRemaining'])->name('bookings.pay-remaining');
    Route::get('/bookings/{booking}/receipt', [\App\Http\Controllers\Cashier\BookingController::class, 'printReceipt'])->name('bookings.receipt');
    Route::get('/payments', [\App\Http\Controllers\Cashier\PaymentController::class, 'index'])->name('payments.index');
});

// =================== ADMIN ROUTES ===================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Lapangan
    Route::resource('courts', \App\Http\Controllers\Admin\CourtController::class);
    Route::post('/courts/{court}/operating-hours', [\App\Http\Controllers\Admin\CourtController::class, 'updateOperatingHours'])->name('courts.operating-hours');

    // Reservasi
    Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.update-status');

    // Member & Kasir
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create-cashier', [\App\Http\Controllers\Admin\UserController::class, 'createCashier'])->name('users.create-cashier');
    Route::post('/users/store-cashier', [\App\Http\Controllers\Admin\UserController::class, 'storeCashier'])->name('users.store-cashier');
    Route::post('/users/{user}/toggle-member-tetap', [\App\Http\Controllers\Admin\UserController::class, 'toggleMemberTetap'])->name('users.toggle-member-tetap');

    // Diskon & Promo
    Route::resource('discounts', \App\Http\Controllers\Admin\DiscountController::class);

    // Turnamen
    Route::resource('tournaments', \App\Http\Controllers\Admin\TournamentController::class);
    Route::get('/tournaments/{tournament}/registrations', [\App\Http\Controllers\Admin\TournamentController::class, 'registrations'])->name('tournaments.registrations');
    Route::put('/tournaments/registrations/{registration}/status', [\App\Http\Controllers\Admin\TournamentController::class, 'updateRegistrationStatus'])->name('tournaments.update-registration-status');

    // Laporan
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
});
