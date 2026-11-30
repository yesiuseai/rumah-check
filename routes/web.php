<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PassportController;
use App\Http\Controllers\TechnicianDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Landing Page ala Ridecheck)
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Verifikasi Publik Paspor Rumah Digital (Tanpa Perlu Login)
Route::post('/verify-passport', [PassportController::class, 'verifySearch'])->name('passport.verify');
Route::get('/passport/{passportCode}', [PassportController::class, 'show'])->name('passport.show');

// Autentikasi & Demo Login Multi-Role
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::post('/demo-technician-login', [AuthController::class, 'demoTechnicianLogin'])->name('login.demo.technician');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================================
// 1. AREA KHUSUS PEMILIK RUMAH (ROLE: OWNER)
// =========================================================================
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/properties', [DashboardController::class, 'storeProperty'])->name('properties.store');

    Route::get('/api/serial-lookup', [AssetController::class, 'lookupSerial'])->name('api.serial.lookup');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

    Route::post('/maintenance-logs', [MaintenanceController::class, 'store'])->name('maintenance.store');
});

// =========================================================================
// 2. AREA KHUSUS TEKNISI TERVERIFIKASI (ROLE: TECHNICIAN)
// =========================================================================
Route::middleware(['auth', 'role:technician'])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/dashboard', [TechnicianDashboardController::class, 'index'])->name('dashboard');
    Route::post('/jobs/{log}/complete', [TechnicianDashboardController::class, 'completeJob'])->name('jobs.complete');
});