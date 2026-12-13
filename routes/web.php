<?php

use App\Http\Controllers\AuthController;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Donation\Models\Donation;
use Illuminate\Support\Facades\Route;

// Route modul Campaign dan Donation dimuat oleh service provider masing-masing.

Route::redirect('/', '/campaigns')->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard pengelolaan: login + role admin atau petugas
Route::get('/manage', function () {
    return view('dashboard', [
        'totalCampaign' => Campaign::count(),
        'totalDonasi'   => Donation::count(),
        'menunggu'      => Donation::where('status', Donation::MENUNGGU)->count(),
        'terkumpul'     => Donation::where('status', Donation::BERHASIL)->sum('amount'),
    ]);
})->middleware(['auth', 'role:admin,petugas'])->name('manage.dashboard');
