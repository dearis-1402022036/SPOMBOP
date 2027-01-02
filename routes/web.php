<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PendapatanController;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/pelanggan', [AdminController::class, 'pelanggan'])->name('admin.pelanggan');
    Route::get('/admin/antrean', [AdminController::class, 'antrean'])->name('admin.antrean');
    Route::post('/admin/antrean/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.antrean.status');
    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/pendapatan', [PendapatanController::class, 'index'])->name('pendapatan');
    });

    Route::get('/admin/paket', [AdminController::class, 'paket'])->name('admin.paket');
    Route::post('/admin/paket', [AdminController::class, 'storePaket'])->name('admin.paket.store');
    Route::put('/admin/paket/{id}', [AdminController::class, 'updatePaket'])->name('admin.paket.update');
    Route::delete('/admin/paket/{id}', [AdminController::class, 'destroyPaket'])->name('admin.paket.destroy');

    Route::get('/lengkapi-data', [UserController::class, 'showLengkapiData'])->name('lengkapi-data');
    Route::post('/lengkapi-data', [UserController::class, 'storeLengkapiData'])->name('lengkapi-data.store');
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/layanan', [UserController::class, 'layanan'])->name('user.layanan');
    Route::get('/user/data-kendaraan', [UserController::class, 'editKendaraan'])->name('user.kendaraan.edit');
    Route::put('/user/data-kendaraan', [UserController::class, 'updateKendaraan'])->name('user.kendaraan.update');
    Route::post('/user/booking', [UserController::class, 'storeBooking'])->name('user.booking.store');
});