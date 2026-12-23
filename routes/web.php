<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverApplicationController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\RideController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/driver/apply', [DriverApplicationController::class, 'show'])->name('driver.apply');
    Route::post('/driver/apply', [DriverApplicationController::class, 'store'])->name('driver.apply.store');
});

Route::view('/offline', 'system.offline')->name('offline');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale');

Route::middleware(['auth'])->group(function () {
Route::get('/rider', [RideController::class, 'index'])->name('rider.index');
Route::post('/rider/estimate', [RideController::class, 'estimate'])->name('rider.estimate');
Route::post('/rider/rides', [RideController::class, 'store'])->name('rider.store');
Route::get('/rider/rides/{ride}', [RideController::class, 'show'])->name('rider.ride');
Route::get('/rider/rides/{ride}/status', [RideController::class, 'status'])->name('rider.status');
Route::post('/rider/rides/{ride}/simulate', [RideController::class, 'simulate'])->name('rider.simulate');
Route::post('/rider/rides/{ride}/cancel', [RideController::class, 'cancel'])->name('rider.cancel');
Route::post('/rider/rides/{ride}/rate', [RideController::class, 'rate'])->name('rider.rate');

Route::get('/driver', [DriverController::class, 'index'])->name('driver.index');
Route::post('/driver/toggle', [DriverController::class, 'toggle'])->name('driver.toggle');
Route::post('/driver/rides/{ride}/accept', [DriverController::class, 'accept'])->name('driver.accept');
Route::post('/driver/rides/{ride}/reject', [DriverController::class, 'reject'])->name('driver.reject');
Route::get('/driver/rides/{ride}', [DriverController::class, 'show'])->name('driver.ride');
Route::post('/driver/rides/{ride}/start', [DriverController::class, 'start'])->name('driver.start');
Route::post('/driver/rides/{ride}/complete', [DriverController::class, 'complete'])->name('driver.complete');
Route::get('/driver/wallet', [DriverController::class, 'wallet'])->name('driver.wallet');
Route::get('/driver/pay', [DriverController::class, 'pay'])->name('driver.pay');
Route::post('/driver/pay', [DriverController::class, 'payStore'])->name('driver.pay.store');

});

Route::middleware(['auth'])->group(function () {
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::post('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::post('/admin/reset', [AdminController::class, 'reset'])->name('admin.reset');
Route::post('/admin/drivers/{driver}/approve', [AdminController::class, 'approve'])->name('admin.approve');
Route::post('/admin/drivers/{driver}/reject', [AdminController::class, 'reject'])->name('admin.reject');
Route::post('/admin/payments/{payment}/confirm', [AdminController::class, 'confirmPayment'])->name('admin.payment.confirm');
Route::post('/admin/payments/{payment}/reject', [AdminController::class, 'rejectPayment'])->name('admin.payment.reject');
});
