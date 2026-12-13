<?php

use App\Modules\Campaign\Controllers\CampaignController;
use App\Modules\Campaign\Controllers\ManageCampaignController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{campaign:slug}', [CampaignController::class, 'show'])->name('campaigns.show');

// Kelola campaign (CRUD synchronous): wajib login dan role admin
Route::middleware(['auth', 'role:admin'])->prefix('manage')->name('manage.')->group(function () {
    Route::get('campaigns/{campaign}/download', [ManageCampaignController::class, 'download'])->name('campaigns.download');
    Route::resource('campaigns', ManageCampaignController::class)->except('show');
});
