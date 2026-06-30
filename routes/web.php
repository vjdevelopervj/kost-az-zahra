<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MainController;

Route::get('/', [MainController::class, 'index'])->name('main');

Route::get('/adminloginpage', [AdminAuthController::class, 'adminloginpage'])->name('adminlogin.page');
Route::post('/adminpanel', [AdminAuthController::class, 'adminauth'])->name('admin.auth');
Route::get('/showdashboard', [AdminAuthController::class, 'showdashboard'])->name('admin.showdashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/dashboard/aktivitas', [DashboardController::class, 'aktivitasTerbaru'])->name('admin.dashboard.aktivitas');

Route::get('/kelolakamar', [KamarController::class, 'index'])->name('admin.kamar');
Route::get('/kelolabooking', [AdminPageController::class, 'kelolabooking'])->name('admin.booking');

Route::get('/kelolapenyewa', [AdminPageController::class, 'kelolapenyewa'])->name('admin.penyewa');
Route::patch('/kelolapenyewa/{id}/status', [AdminPageController::class, 'updateStatusPenyewa'])->name('admin.penyewa.update_status');

Route::get('/kelolastatuskamar', [KamarController::class, 'statusIndex'])->name('admin.statuskamar');

Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/kelola-kamar',         [KamarController::class, 'index'])->name('kelola-kamar');
    Route::post('/kelola-kamar',        [KamarController::class, 'store'])->name('kelola-kamar.store');
    Route::delete('/kelola-kamar/{id}', [KamarController::class, 'destroy'])->name('kelola-kamar.destroy');
    Route::put('/kelola-kamar/{id}',    [KamarController::class, 'update'])->name('kelola-kamar.update');

    Route::get('/kelola-status-kamar',              [KamarController::class, 'statusIndex'])->name('kelola-status-kamar');
    Route::post('/kelola-status-kamar/{id}/status', [KamarController::class, 'updateStatus'])->name('kelola-status-kamar.update');

    Route::get('/denah-lantai-1', [KamarController::class, 'denahLantai1'])->name('denah.lantai1');
    Route::get('/denah-lantai-2', [KamarController::class, 'denahLantai2'])->name('denah.lantai2');

    Route::get('/kelola-denah', [KamarController::class, 'kelolaDenahIndex'])->name('kelola-denah');
    Route::post('/kelola-denah/simpan', [KamarController::class, 'simpanUrutan'])->name('kelola-denah.simpan');
});

Route::post('/submit-booking',      [BookingController::class, 'store'])->name('booking.store');
Route::post('/submit-payment',      [BookingController::class, 'storePayment'])->name('booking.payment');
Route::get('/booking/check-status', [BookingController::class, 'checkStatus'])->name('booking.checkStatus');
Route::post('/booking/cancel',      [BookingController::class, 'cancel'])->name('booking.cancel');

Route::post('/admin/booking/{id}/approve', [BookingController::class, 'approve'])->name('admin.booking.approve');
Route::post('/admin/booking/{id}/reject',  [BookingController::class, 'reject'])->name('admin.booking.reject');
