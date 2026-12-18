<?php

use App\Http\Controllers\Admin\AnalyticsReportController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ServiceReportController;
use App\Http\Controllers\Admin\TerminalController;
use App\Http\Controllers\Admin\TransitRouteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTransitController;
use Illuminate\Support\Facades\Route;

// Halaman Publik TransLoka
Route::get('/', [PublicTransitController::class, 'home'])->name('home');
Route::get('/jadwal', [PublicTransitController::class, 'schedules'])->name('schedules.public');
Route::get('/rute', [PublicTransitController::class, 'routesDirectory'])->name('routes.public');
Route::get('/laporan-layanan', [PublicTransitController::class, 'reportPage'])->name('reports.page');
Route::post('/laporan-layanan', [PublicTransitController::class, 'submitReport'])->name('reports.submit');

// Pemesanan & E-Tiket Penumpang
Route::get('/pesan/{schedule}', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/pesan/{schedule}', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/tiket/cek', [BookingController::class, 'lookup'])->name('bookings.lookup');
Route::get('/tiket/{bookingCode}', [BookingController::class, 'show'])->name('bookings.show');
Route::post('/tiket/{bookingCode}/bayar', [BookingController::class, 'confirmPayment'])->name('bookings.confirm-payment');
Route::post('/tiket/{bookingCode}/batal', [BookingController::class, 'cancelByPassenger'])->name('bookings.cancel-passenger');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/tiket-saya', [BookingController::class, 'myBookings'])->name('bookings.mine');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Panel Pengelola & Operator Transportasi
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'operator'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('terminals', TerminalController::class)->except(['show']);
        Route::patch('terminals/{terminal}/toggle', [TerminalController::class, 'toggleStatus'])
            ->name('terminals.toggle');

        Route::resource('routes', TransitRouteController::class)->except(['show']);
        Route::patch('routes/{route}/toggle', [TransitRouteController::class, 'toggleStatus'])
            ->name('routes.toggle');

        Route::resource('drivers', DriverController::class)->except(['show']);
        Route::patch('drivers/{driver}/status', [DriverController::class, 'updateStatus'])
            ->name('drivers.status');

        Route::resource('vehicles', VehicleController::class)->except(['show']);
        Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])
            ->name('vehicles.status');

        Route::resource('schedules', ScheduleController::class)->except(['show']);
        Route::patch('schedules/{schedule}/status', [ScheduleController::class, 'updateStatus'])
            ->name('schedules.status');
        Route::post('schedules/{schedule}/duplicate', [ScheduleController::class, 'duplicateNextDay'])
            ->name('schedules.duplicate');

        Route::get('bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
        Route::get('bookings/export-csv', [BookingManagementController::class, 'exportCsv'])->name('bookings.export-csv');
        Route::post('bookings/verify', [BookingManagementController::class, 'verifyCode'])->name('bookings.verify');
        Route::post('bookings/bulk', [BookingManagementController::class, 'bulkAction'])->name('bookings.bulk');
        Route::patch('bookings/{booking}/paid', [BookingManagementController::class, 'markPaid'])->name('bookings.paid');
        Route::patch('bookings/{booking}/checkin', [BookingManagementController::class, 'checkIn'])->name('bookings.checkin');
        Route::patch('bookings/{booking}/cancel', [BookingManagementController::class, 'cancel'])->name('bookings.cancel');

        Route::get('reports', [ServiceReportController::class, 'index'])->name('reports.index');
        Route::patch('reports/{report}', [ServiceReportController::class, 'update'])->name('reports.update');
        Route::delete('reports/{report}', [ServiceReportController::class, 'destroy'])->name('reports.destroy');

        Route::get('rekap', [AnalyticsReportController::class, 'index'])->name('analytics.index');
        Route::get('rekap/export-csv', [AnalyticsReportController::class, 'exportCsv'])->name('analytics.export-csv');

        Route::resource('users', UserController::class)->except(['show']);
    });
