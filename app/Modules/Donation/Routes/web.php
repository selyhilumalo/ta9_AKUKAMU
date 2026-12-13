<?php

use App\Modules\Donation\Controllers\DonationController;
use App\Modules\Donation\Controllers\ManageDonationController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
Route::post('/campaigns/{campaign:slug}/donations', [DonationController::class, 'store'])->name('donations.store');

// Kelola donasi (CRUD AJAX): wajib login, role admin atau petugas
Route::middleware(['auth', 'role:admin,petugas'])->prefix('manage')->name('manage.')->group(function () {
    Route::get('donations', [ManageDonationController::class, 'index'])->name('donations.index');
    Route::get('donations/list', [ManageDonationController::class, 'list'])->name('donations.list');
    Route::post('donations', [ManageDonationController::class, 'store'])->name('donations.store');
    Route::get('donations/{donation}', [ManageDonationController::class, 'show'])->whereNumber('donation')->name('donations.show');
    Route::put('donations/{donation}', [ManageDonationController::class, 'update'])->whereNumber('donation')->name('donations.update');

    // Hapus hanya untuk admin (petugas ditolak middleware)
    Route::delete('donations/{donation}', [ManageDonationController::class, 'destroy'])
        ->whereNumber('donation')
        ->middleware('role:admin')
        ->name('donations.destroy');
});
